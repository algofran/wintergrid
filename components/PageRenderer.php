<?php namespace Visdat\PageBuilder\Components;

use Cms\Classes\ComponentBase;
use Visdat\PageBuilder\Models\LandingPage;

/**
 * PageRenderer component.
 *
 * Retrieves landing page data based on a provided slug and returns the
 * JSON‑encoded layout array. This data can be used in a CMS page
 * to render the corresponding blocks.
 */
class PageRenderer extends ComponentBase
{
    /**
     * {@inheritdoc}
     */
    public function componentDetails()
    {
        return [
            'name'        => 'Page Renderer',
            'description' => 'Renders a landing page from GridStack JSON',
        ];
    }

    /**
     * Defines component properties.
     *
     * @return array
     */
    public function defineProperties()
    {
        return [
            'slug' => [
                'title'   => 'Slug',
                'type'    => 'string',
                'default' => '{{ :slug }}',
            ],
        ];
    }

    /**
     * Retrieves the page data for the current slug.
     *
     * @return array
     */
    public function pageData()
    {
        $slug = $this->property('slug');
        $page = LandingPage::whereSlug($slug)->where('is_published', true)->first();
        return $page ? $page->layout_json : [];
    }
}