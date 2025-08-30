<?php namespace Visdat\PageBuilder\Models;

use Model;

/**
 * LandingPage model.
 *
 * Represents a single landing page record for the PageBuilder plugin. The
 * corresponding database table stores the page title, slug, JSON layout and
 * publish status. JSON‑encoded attributes are cast using the `$jsonable`
 * property, and fields accessible via mass assignment are defined in
 * `$fillable`.
 */
class LandingPage extends Model
{
    /**
     * @var string The database table used by the model.
     */
    public $table = 'visdat_pagebuilder_pages';

    /**
     * @var array Attributes that should be cast to JSON automatically.
     */
    protected $jsonable = ['layout_json'];

    /**
     * @var array Attributes that are mass assignable.
     */
    protected $fillable = ['title', 'slug', 'layout_json', 'is_published'];

    /**
     * @var array Validation rules for this model.
     */
    public $rules = [
        'title' => 'required',
        'slug'  => 'required|alpha_dash|unique:visdat_pagebuilder_pages',
    ];
}