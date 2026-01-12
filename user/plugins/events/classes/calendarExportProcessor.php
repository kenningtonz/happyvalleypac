<?php

namespace Events;

require_once __DIR__.'/../vendor/autoload.php';

use Carbon\Carbon;

/**
 * Events Plugin Calendar Export Class
 *
 * This class provides functionality to generate calendar export links and
 * ICS files for events, supporting Google Calendar, Apple Calendar, and
 * general ICS file downloads.
 *
 * @package    Events
 * @author     Assistant
 * @copyright  2024
 * @license    MIT
 * @version    1.0.0
 * @since      1.0.0 Initial Release
 */
class CalendarExportProcessor
{
    /**
     * Generate Google Calendar URL
     *
     * @param array $event Event data
     * @return string Google Calendar URL
     */
    public function generateGoogleCalendarUrl($event)
    {
        $start = Carbon::parse($event['start']);
        $end = isset($event['end']) ? Carbon::parse($event['end']) : $start->copy()->addHour();
        
        $params = [
            'action' => 'TEMPLATE',
            'text' => $event['title'] ?? 'Event',
            'dates' => $start->format('Ymd\THis\Z') . '/' . $end->format('Ymd\THis\Z'),
            'details' => $event['description'] ?? '',
            'location' => $event['location'] ?? '',
        ];
        
        return 'https://calendar.google.com/calendar/u/0/r/eventedit?' . http_build_query($params);
    }
    
    /**
     * Generate Apple Calendar URL
     *
     * @param array $event Event data
     * @return string Apple Calendar URL
     */
    public function generateAppleCalendarUrl($event)
    {
        $start = Carbon::parse($event['start']);
        $end = isset($event['end']) ? Carbon::parse($event['end']) : $start->copy()->addHour();
        
        $params = [
            'title' => $event['title'] ?? 'Event',
            'start' => $start->format('Y-m-d\TH:i:s'),
            'end' => $end->format('Y-m-d\TH:i:s'),
            'description' => $event['description'] ?? '',
            'location' => $event['location'] ?? '',
        ];
        
        return 'data:text/calendar;charset=utf8,' . $this->generateICSContent($event);
    }
    
    /**
     * Generate ICS file content
     *
     * @param array $event Event data
     * @return string ICS file content
     */
    public function generateICSContent($event)
    {
        $start = Carbon::parse($event['start']);
        $end = isset($event['end']) ? Carbon::parse($event['end']) : $start->copy()->addHour();
        
        $ics = "BEGIN:VCALENDAR\r\n";
        $ics .= "VERSION:2.0\r\n";
        $ics .= "PRODID:-//Grav Events Plugin//Calendar Export//EN\r\n";
        $ics .= "CALSCALE:GREGORIAN\r\n";
        $ics .= "METHOD:PUBLISH\r\n";
        $ics .= "BEGIN:VEVENT\r\n";
        $ics .= "UID:" . uniqid() . "@" . (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost') . "\r\n";
        $ics .= "DTSTART:" . $start->format('Ymd\THis\Z') . "\r\n";
        $ics .= "DTEND:" . $end->format('Ymd\THis\Z') . "\r\n";
        $ics .= "SUMMARY:" . $this->escapeICSValue($event['title'] ?? 'Event') . "\r\n";
        
        if (isset($event['description'])) {
            $ics .= "DESCRIPTION:" . $this->escapeICSValue($event['description']) . "\r\n";
        }
        
        if (isset($event['location'])) {
            $ics .= "LOCATION:" . $this->escapeICSValue($event['location']) . "\r\n";
        }
        
        $ics .= "DTSTAMP:" . Carbon::now()->format('Ymd\THis\Z') . "\r\n";
        $ics .= "END:VEVENT\r\n";
        $ics .= "END:VCALENDAR\r\n";
        
        return $ics;
    }
    
    /**
     * Generate ICS file download URL
     *
     * @param array $event Event data
     * @return string ICS file download URL
     */
    public function generateICSDownloadUrl($event)
    {
        $icsContent = $this->generateICSContent($event);
        $filename = 'event-' . Carbon::parse($event['start'])->format('Y-m-d') . '.ics';
        
        return 'data:text/calendar;charset=utf8;filename=' . $filename . ',' . urlencode($icsContent);
    }
    
    /**
     * Escape ICS value
     *
     * @param string $value Value to escape
     * @return string Escaped value
     */
    private function escapeICSValue($value)
    {
        $value = str_replace(["\r\n", "\r", "\n"], '\\n', $value);
        $value = str_replace(',', '\,', $value);
        $value = str_replace(';', '\;', $value);
        $value = str_replace('\\', '\\\\', $value);
        
        return $value;
    }
    
    /**
     * Check if an event is in the past
     *
     * @param array $event Event data
     * @return bool True if event is in the past
     */
    private function isEventInPast($event)
    {
        if (!isset($event['start'])) {
            return false;
        }
        
        // Use end date if available, otherwise use start date
        $eventDate = isset($event['end']) ? $event['end'] : $event['start'];
        $eventTime = Carbon::parse($eventDate);
        $now = Carbon::now();
        
        return $eventTime->isPast();
    }
    
    /**
     * Check if an event has a specific day (not just month/year)
     *
     * @param array $event Event data
     * @return bool True if event has a specific day
     */
    private function hasSpecificDay($event)
    {
        if (!isset($event['start'])) {
            return false;
        }
        
        try {
            $startDate = Carbon::parse($event['start']);
            // Check if the date has a specific day (not just month/year)
            // If the day is 1 and time is 00:00:00, it might be just month/year
            return $startDate->day > 1 || $startDate->hour > 0 || $startDate->minute > 0 || $startDate->second > 0;
        } catch (\Exception $e) {
            return false;
        }
    }
    
    /**
     * Get calendar export buttons HTML
     *
     * @param array $event Event data
     * @return string HTML for calendar export buttons
     */
    public function getCalendarExportButtons($event)
    {
        try {
            if (!isset($event['start'])) {
                return '';
            }
            
            // Don't show buttons for past events
            if ($this->isEventInPast($event)) {
                return '';
            }
            
            // Don't show buttons for events without specific days (month/year only)
            if (!$this->hasSpecificDay($event)) {
                return '';
            }
            
            // Get plugin configuration
            $grav = \Grav\Common\Grav::instance();
            $config = $grav['config']->get('plugins.events');
            
            // Check if calendar export is enabled
            if (!isset($config['calendar_export']['enabled']) || !$config['calendar_export']['enabled']) {
                return '';
            }
            
            $buttonStyle = isset($config['calendar_export']['button_style']) ? $config['calendar_export']['button_style'] : 'modern';
            $html = '<div class="calendar-export-buttons ' . $buttonStyle . '">';
            
            // Google Calendar button
            if (isset($config['calendar_export']['show_google_calendar']) && $config['calendar_export']['show_google_calendar']) {
                $googleUrl = $this->generateGoogleCalendarUrl($event);
                $html .= '<a href="' . $googleUrl . '" target="_blank" class="calendar-export-btn google-calendar" title="Add to Google Calendar">';
                $html .= '<svg class="calendar-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>';
                $html .= '<span>Google Calendar</span>';
                $html .= '</a>';
            }
            
            // Apple Calendar button
            if (isset($config['calendar_export']['show_apple_calendar']) && $config['calendar_export']['show_apple_calendar']) {
                $appleUrl = $this->generateAppleCalendarUrl($event);
                $html .= '<a href="' . $appleUrl . '" class="calendar-export-btn apple-calendar" title="Add to Apple Calendar">';
                $html .= '<svg class="calendar-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>';
                $html .= '<span>Apple Calendar</span>';
                $html .= '</a>';
            }
            
            // ICS Download button
            if (isset($config['calendar_export']['show_ics_download']) && $config['calendar_export']['show_ics_download']) {
                $icsUrl = $this->generateICSDownloadUrl($event);
                $html .= '<a href="' . $icsUrl . '" download class="calendar-export-btn ics-download" title="Download ICS File">';
                $html .= '<svg class="calendar-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M5,20H19V18H5M19,9H15L13,7H9V9H15V12L19,8V9M17,3H5C3.89,3 3,3.89 3,5V15A2,2 0 0,0 5,17H17A2,2 0 0,0 19,15V5C19,3.89 18.1,3 17,3Z"/></svg>';
                $html .= '<span>Download ICS</span>';
                $html .= '</a>';
            }
            
            $html .= '</div>';
            
            return $html;
        } catch (\Exception $e) {
            // Return error message for debugging
            return '<div class="calendar-export-error" style="color: red; padding: 10px; border: 1px solid red; background: #ffe6e6;">Error generating calendar export buttons: ' . $e->getMessage() . '</div>';
        }
    }
} 