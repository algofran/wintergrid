<?php namespace Visdat\PageBuilder;

use Backend;
use System\Classes\PluginBase;

/**
 * Plugin registration class for the Visdat PageBuilder plugin.
 *
 * This plugin adds a drag‑and‑drop landing page builder to WinterCMS. It
 * registers backend navigation and a frontend component for rendering
 * the constructed pages. See README.md for installation and usage.
 */
class Plugin extends PluginBase
{
    /**
     * Returns plugin details used by WinterCMS to describe this plugin.
     *
     * @return array
     */
    public function pluginDetails()
    {
        return [
            'name'        => 'Page Builder',
            'description' => 'Drag‑and‑drop landing page builder using GridStack.js',
            'author'      => 'Visdat',
            'icon'        => 'icon-th',
        ];
    }

    /**
     * Registers backend navigation for this plugin.
     *
     * @return array
     */
    public function registerNavigation()
    {
        return [
            'pagebuilder' => [
                'label' => 'Landing Pages',
                'url'   => Backend::url('visdat/pagebuilder/landingpages'),
                'icon'  => 'icon-file',
                'order' => 500,
            ],
        ];
    }

    /**
     * Registers frontend components provided by this plugin.
     *
     * @return array
     */
    public function registerComponents()
    {
        return [
            'Visdat\PageBuilder\Components\PageRenderer' => 'pageRenderer',
        ];
    }
}