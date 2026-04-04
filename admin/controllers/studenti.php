<?php
defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Factory;
use Joomla\CMS\Response\JsonResponse;

class MobilitascolasticaControllerStudenti extends AdminController
{
    public function save()
    {
        $model = $this->getModel('studenti');
        $data = $this->input->post->getArray();

        $id = $model->saveStudente($data);

        if ($id) {
            $this->setMessage('Studente salvato correttamente');
        } else {
            $this->setMessage('Errore nel salvataggio dello studente', 'error');
        }

        $this->setRedirect('index.php?option=com_mobilitascolastica&view=studenti');
    }

    public function edit()
    {
        $id = $this->input->getInt('id', 0);
        $this->setRedirect('index.php?option=com_mobilitascolastica&view=studenti&layout=edit&id=' . $id);
    }

    public function add()
    {
        $this->setRedirect('index.php?option=com_mobilitascolastica&view=studenti&layout=form');
    }

    public function delete()
    {
        $model = $this->getModel('studenti');
        $id = $this->input->getInt('id');

        if ($model->deleteStudente($id)) {
            $this->setMessage('Studente eliminato correttamente');
        } else {
            $this->setMessage('Errore nell\'eliminazione dello studente', 'error');
        }

        $this->setRedirect('index.php?option=com_mobilitascolastica&view=studenti');
    }

    public function cancel()
    {
        $this->setRedirect('index.php?option=com_mobilitascolastica&view=studenti');
    }
}