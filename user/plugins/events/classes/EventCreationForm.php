<?php

namespace Grav\Plugin\Events;

use Grav\Common\Grav;
use Grav\Common\Page\Page;
use Grav\Common\Page\Pages;
use Grav\Common\Data\Data;
use Grav\Common\Utils;
use Grav\Plugin\Form\Form;

class EventCreationForm
{
    protected $grav;
    protected $form;
    protected $data;

    public function __construct()
    {
        $this->grav = Grav::instance();
    }

    public function handleFormSubmission($form, $data)
    {
        $this->form = $form;
        $this->data = $data;

        // Get the events page that contains this form
        $eventsPage = $this->getEventsPage();
        if (!$eventsPage) {
            throw new \Exception('Events page not found');
        }

        // Create the event folder structure
        $eventFolder = $this->createEventFolder($eventsPage);
        
        // Create the event page (no index page needed)
        $eventPage = $this->createEventPage($eventFolder);

        return [
            'success' => true,
            'message' => 'Event created successfully!',
            'folder' => $eventFolder->route(),
            'event' => $eventPage->route()
        ];
    }

    protected function getEventsPage()
    {
        // Get the current page context
        $uri = $this->grav['uri'];
        $route = $uri->route();
        
        // Find the events page
        $pages = $this->grav['pages'];
        return $pages->find($route);
    }

    protected function createEventFolder($eventsPage)
    {
        $title = $this->data['new_event_title'] ?? '';
        
        // Always generate folder name from title
        $folderName = $this->generateFolderName($title);
        
        // Ensure folder name is valid
        $folderName = $this->sanitizeFolderName($folderName);
        
        // Get the next available number for this event folder
        $nextNumber = $this->getNextEventFolderNumber($eventsPage);
        
        // Create numbered folder name
        $numberedFolderName = sprintf('%02d.%s', $nextNumber, $folderName);
        
        // Create folder path
        $folderPath = $eventsPage->path() . '/' . $numberedFolderName;
        
        // Create the folder
        if (!is_dir($folderPath)) {
            mkdir($folderPath, 0755, true);
        }
        
        // Create folder.yaml file
        $folderYaml = [
            'title' => $title,
            'visible' => false,
            'routable' => false
        ];
        
        $folderYamlPath = $folderPath . '/folder.yaml';
        file_put_contents($folderYamlPath, $this->arrayToYaml($folderYaml));
        
        // Create the folder page object
        $folderPage = new Page();
        $folderPage->init(new \SplFileInfo($folderPath), 'default');
        
        return $folderPage;
    }



    protected function createEventPage($eventFolder)
    {
        $title = $this->data['new_event_title'] ?? '';
        $description = $this->data['new_event_description'] ?? '';
        $startDate = $this->data['new_event_start_date'] ?? '';
        $endDate = $this->data['new_event_end_date'] ?? '';
        $location = $this->data['new_event_location'] ?? '';
        $status = $this->data['new_event_status'] ?? 'scheduled';
        
        // Create event.md file directly in the event folder
        $eventContent = $this->generateEventContent($title, $description, $startDate, $endDate, $location, $status);
        
        $eventPath = $eventFolder->path() . '/event.md';
        file_put_contents($eventPath, $eventContent);
        
        // Create the event page object
        $eventPage = new Page();
        $eventPage->init(new \SplFileInfo($eventPath), 'event');
        
        return $eventPage;
    }

    protected function generateFolderName($title)
    {
        // Convert title to lowercase, replace spaces with hyphens, remove special chars
        $folderName = strtolower($title);
        $folderName = preg_replace('/[^a-z0-9\s-]/', '', $folderName);
        $folderName = preg_replace('/\s+/', '-', $folderName);
        $folderName = trim($folderName, '-');
        
        // Ensure it's not empty
        if (empty($folderName)) {
            $folderName = 'event-' . time();
        }
        
        return $folderName;
    }

    protected function sanitizeFolderName($folderName)
    {
        // Remove any invalid characters
        $folderName = preg_replace('/[^a-z0-9\-]/', '', $folderName);
        
        // Ensure it starts with a letter
        if (!preg_match('/^[a-z]/', $folderName)) {
            $folderName = 'e-' . $folderName;
        }
        
        return $folderName;
    }

    protected function getNextEventFolderNumber($eventsPage)
    {
        $eventsPath = $eventsPage->path();
        $nextNumber = 1;
        
        // Scan existing folders to find the highest number
        if (is_dir($eventsPath)) {
            $folders = scandir($eventsPath);
            foreach ($folders as $folder) {
                if ($folder !== '.' && $folder !== '..' && is_dir($eventsPath . '/' . $folder)) {
                    // Check if folder name matches pattern XX.folder-name
                    if (preg_match('/^(\d+)\./', $folder, $matches)) {
                        $folderNumber = (int)$matches[1];
                        if ($folderNumber >= $nextNumber) {
                            $nextNumber = $folderNumber + 1;
                        }
                    }
                }
            }
        }
        
        return $nextNumber;
    }



    protected function generateEventContent($title, $description, $startDate, $endDate, $location, $status)
    {
        $content = "---\n";
        $content .= "title: {$title}\n";
        $content .= "visible: true\n";
        $content .= "routable: true\n";
        $content .= "template: event\n";
        $content .= "taxonomy:\n";
        $content .= "  type: event\n";
        $content .= "event:\n";
        $content .= "  status: {$status}\n";
        
        if (!empty($startDate)) {
            $content .= "  start: {$startDate}\n";
        }
        
        if (!empty($endDate)) {
            $content .= "  end: {$endDate}\n";
        }
        
        if (!empty($location)) {
            $content .= "  location: {$location}\n";
        }
        
        $content .= "---\n\n";
        
        if (!empty($description)) {
            $content .= "{$description}\n\n";
        }
        
        $content .= "## Event Details\n\n";
        
        if (!empty($startDate)) {
            $content .= "**Start:** {$startDate}\n\n";
        }
        
        if (!empty($endDate)) {
            $content .= "**End:** {$endDate}\n\n";
        }
        
        if (!empty($location)) {
            $content .= "**Location:** {$location}\n\n";
        }
        
        $content .= "**Status:** {$status}\n\n";
        
        $content .= "---\n\n";
        $content .= "This event was created through the events admin interface.\n";
        
        return $content;
    }

    protected function arrayToYaml($array)
    {
        $yaml = '';
        foreach ($array as $key => $value) {
            if (is_bool($value)) {
                $value = $value ? 'true' : 'false';
            } elseif (is_string($value) && strpos($value, ':') !== false) {
                $value = '"' . $value . '"';
            }
            $yaml .= "{$key}: {$value}\n";
        }
        return $yaml;
    }
} 