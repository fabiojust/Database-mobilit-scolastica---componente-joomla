<?php

namespace Fabiojust\Component\MobilitaScolastica\Site\View\Lista;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;

class HtmlView extends BaseHtmlView
{
    protected $students;
    protected $config;

    public function display($tpl = null)
    {
        $model = $this->getModel();
        
        // Recupera filtri da request
        $app = Factory::getApplication();
        $filters = [
            'nome' => $app->input->get('nome', '', 'STRING'),
            'classe' => $app->input->get('classe', '', 'STRING'),
            'anno' => $app->input->get('anno', '', 'STRING'),
            'lingua' => $app->input->get('lingua', '', 'STRING'),
        ];

        $model->setState('filter', $filters);

        $this->students = $model->getItems();
        $this->config = $model->getConfiguration();

        parent::display($tpl);
    }
}