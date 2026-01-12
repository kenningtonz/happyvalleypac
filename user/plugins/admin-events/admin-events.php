<?php
namespace Grav\Plugin;

use Grav\Common\Plugin;
use Grav\Common\Page\Page;
use Grav\Common\Page\Pages;
use Grav\Common\Grav;
use RocketTheme\Toolbox\Event\Event;

class AdminEventsPlugin extends Plugin
{
    public static function getSubscribedEvents()
    {
        return [
            'onPluginsInitialized' => ['onPluginsInitialized', 0],
        ];
    }

    public function onPluginsInitialized()
    {
        // Only run in admin context
        if (!$this->isAdmin()) {
            return;
        }

        $this->enable([
            'onAdminTwigTemplatePaths' => ['onAdminTwigTemplatePaths', 0],
            'onAdminMenu' => ['onAdminMenu', 0],
            'onAdminPageInitialized' => ['onAdminPageInitialized', 0],
        ]);
    }

    public function onAdminTwigTemplatePaths($event)
    {
        $paths = $event['paths'];
        $paths[] = __DIR__ . '/admin/themes/grav/templates';
        $event['paths'] = $paths;
    }

    public function onAdminMenu()
    {
        // Add Events to the admin menu
        $this->grav['twig']->plugins_hooked_nav['Events'] = [
            'route' => '/admin-events',
            'icon' => 'fa-calendar',
            'authorize' => ['admin.login', 'admin.super'],
            'priority' => 10
        ];
    }

    public function onAdminPageInitialized()
    {
        $uri = $this->grav['uri'];
        $route = $uri->route();
        
        if ($route === '/admin-events') {
            $this->enable([
                'onTwigSiteVariables' => ['onTwigSiteVariables', 0],
                'onAdminAssets' => ['onAdminAssets', 0],
            ]);
        }
    }

    public function onTwigSiteVariables()
    {
        $this->grav['twig']->twig_vars['admin_events'] = $this->getEventPages();
        $this->grav['twig']->twig_vars['admin_route'] = $this->grav['admin']->base;
        $this->grav['twig']->twig_vars['base_url_relative_frontend'] = $this->grav['base_url_relative'];
    }

    public function onAdminAssets()
    {
        $this->grav['assets']->addCss('plugin://admin-events/assets/admin-events.css');
    }

    private function getEventPages()
    {
        $pages = $this->grav['pages'];
        $allPages = $pages->all();
        $eventPages = [];

        foreach ($allPages as $page) {
            if ($page->header() && isset($page->header()->type) && $page->header()->type === 'event') {
                $eventPages[] = $page;
            }
        }

        return $eventPages;
    }
} 