<?php
namespace Grav\Plugin\Events\Admin;

use Grav\Common\Grav;
use Grav\Common\Page\Page;
use Grav\Common\Page\Pages;
use Grav\Common\Plugin;
use Grav\Common\Uri;
use Grav\Common\Utils;

class EventsController
{
    protected $grav;
    protected $template;
    protected $route;
    protected $location;
    protected $method;
    protected $params;
    protected $data;

    public function __construct()
    {
        $this->grav = Grav::instance();
        $this->template = 'admin/events';
        $this->route = $this->grav['admin']->route;
        $this->location = $this->grav['admin']->location;
        $this->method = $this->grav['admin']->method;
        $this->params = $this->grav['admin']->params;
        $this->data = $this->grav['admin']->data;
    }

    public function index()
    {
        $page = $this->grav['page'];
        $pages = $this->grav['pages'];
        
        // Get all event pages
        $events = $pages->all()->ofType('event')->published();
        
        // Sort by start date
        $events = $events->order('header.event.start', 'asc');
        
        $this->grav['twig']->twig_vars['events'] = $events;
        $this->grav['twig']->twig_vars['template'] = $this->template;
        
        return $this->grav['twig']->twig()->render($this->template . '.html.twig', $this->grav['twig']->twig_vars);
    }

    public function add()
    {
        if ($this->method === 'POST') {
            $data = $this->data['event'] ?? [];
            
            try {
                // Create event using the existing EventCreationForm
                require_once __DIR__ . '/../classes/EventCreationForm.php';
                $eventHandler = new \Grav\Plugin\Events\EventCreationForm();
                
                $result = $eventHandler->handleFormSubmission(null, [
                    'new_event_title' => $data['title'] ?? '',
                    'new_event_description' => $data['description'] ?? '',
                    'new_event_start_date' => $data['start_date'] ?? '',
                    'new_event_end_date' => $data['end_date'] ?? '',
                    'new_event_location' => $data['location'] ?? '',
                    'new_event_status' => $data['status'] ?? 'scheduled'
                ]);
                
                $this->grav['messages']->add($result['message'], 'success');
                
            } catch (\Exception $e) {
                $this->grav['messages']->add('Error creating event: ' . $e->getMessage(), 'error');
            }
        }
        
        $this->grav->redirect($this->grav['admin']->base . '/events');
    }

    public function edit()
    {
        if ($this->method === 'POST') {
            $data = $this->data['event'] ?? [];
            $eventId = $data['id'] ?? null;
            
            if ($eventId) {
                try {
                    $pages = $this->grav['pages'];
                    $event = $pages->find($eventId);
                    
                    if ($event) {
                        $header = $event->header();
                        $header->title = $data['title'] ?? $header->title;
                        $header->description = $data['description'] ?? $header->description;
                        $header->event['start'] = $data['start_date'] ?? $header->event['start'];
                        $header->event['end'] = $data['end_date'] ?? $header->event['end'];
                        $header->event['location'] = $data['location'] ?? $header->event['location'];
                        $header->event['status'] = $data['status'] ?? $header->event['status'];
                        
                        $event->header($header);
                        $event->save();
                        
                        $this->grav['messages']->add('Event updated successfully', 'success');
                    }
                    
                } catch (\Exception $e) {
                    $this->grav['messages']->add('Error updating event: ' . $e->getMessage(), 'error');
                }
            }
        }
        
        $this->grav->redirect($this->grav['admin']->base . '/events');
    }

    public function delete()
    {
        if ($this->method === 'POST') {
            $data = $this->data['event'] ?? [];
            $eventId = $data['id'] ?? null;
            
            if ($eventId) {
                try {
                    $pages = $this->grav['pages'];
                    $event = $pages->find($eventId);
                    
                    if ($event) {
                        $event->delete();
                        $this->grav['messages']->add('Event deleted successfully', 'success');
                    }
                    
                } catch (\Exception $e) {
                    $this->grav['messages']->add('Error deleting event: ' . $e->getMessage(), 'error');
                }
            }
        }
        
        $this->grav->redirect($this->grav['admin']->base . '/events');
    }
} 