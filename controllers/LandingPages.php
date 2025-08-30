<?php namespace Visdat\PageBuilder\Controllers;

use BackendMenu;
use Backend\Classes\Controller;
use Visdat\PageBuilder\Models\LandingPage;
use Response;

/**
 * LandingPages backend controller.
 *
 * Provides list and form behavior for managing LandingPage records and hosts
 * the drag‑and‑drop page builder interface in the WinterCMS backend.
 */
class LandingPages extends Controller
{
    /**
     * {@inheritdoc}
     */
    public $implement = ['Backend.Behaviors.ListController', 'Backend.Behaviors.FormController'];

    /**
     * {@inheritdoc}
     */
    public $listConfig = 'landingpages/config_list.yaml';

    /**
     * {@inheritdoc}
     */
    public $formConfig = 'landingpages/config_form.yaml';

    /**
     * LandingPages constructor.
     */
    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Visdat.PageBuilder', 'pagebuilder', 'pages');
        // Load builder assets
        $this->addCss('/plugins/visdat/pagebuilder/assets/css/builder.css');
        $this->addJs('/plugins/visdat/pagebuilder/assets/js/gridstack.min.js');
        $this->addJs('/plugins/visdat/pagebuilder/assets/js/builder.js');
    }

    /**
     * AJAX handler for saving a landing page's layout.
     *
     * Reads the layout JSON from POST and updates the corresponding record.
     *
     * @return array|\Illuminate\Http\Response
     */
    public function onSaveLayout()
    {
        $id     = post('id');
        $layout = post('layout_json');

        if (!$id) {
            return Response::make('Missing id', 400);
        }

        $page = LandingPage::find($id);
        if (!$page) {
            return Response::make('Not found', 404);
        }

        $page->layout_json = json_decode($layout, true);
        $page->save();

        return ['status' => 'ok'];
    }
}