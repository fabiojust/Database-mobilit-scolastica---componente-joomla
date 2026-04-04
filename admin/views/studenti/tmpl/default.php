<?php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Layout\LayoutHelper;

HTMLHelper::__('bootstrap.tooltip');
?>

<div class="card">
    <div class="card-body">
        <?php echo LayoutHelper::render('joomla.searchtools.default', array('view' => $this)); ?>
        
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th><?php echo HTMLHelper::__('grid.sort', 'Cognome, Nome', 'a.cognome', $this->state->get('list.direction'), $this->state->get('list.ordering')); ?></th>
                    <th width="10%"><?php echo HTMLHelper::__('grid.sort', 'Classe', 'a.classe', $this->state->get('list.direction'), $this->state->get('list.ordering')); ?></th>
                    <th width="15%"><?php echo HTMLHelper::__('grid.sort', 'Anno Scolastico', 'a.anno_scolastico', $this->state->get('list.direction'), $this->state->get('list.ordering')); ?></th>
                    <th width="15%">Lingua Veicolare</th>
                    <th width="15%">Email</th>
                    <th width="10%">Azioni</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($this->items): ?>
                    <?php foreach ($this->items as $i => $item): ?>
                        <tr>
                            <td><?php echo $item->id; ?></td>
                            <td>
                                <strong><?php echo $item->cognome; ?></strong>, 
                                <?php echo $item->nome; ?>
                            </td>
                            <td><?php echo $item->classe; ?></td>
                            <td><?php echo $item->anno_scolastico; ?></td>
                            <td><?php echo $item->lingua_veicolare ?: '—'; ?></td>
                            <td><?php echo $item->email_studente ?: '—'; ?></td>
                            <td>
                                <a href="index.php?option=com_mobilitascolastica&task=studenti.edit&id=<?php echo $item->id; ?>" class="btn btn-primary btn-sm">
                                    <span class="icon-pencil"></span> Modifica
                                </a>
                                <a href="index.php?option=com_mobilitascolastica&task=studenti.delete&id=<?php echo $item->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Sei sicuro?');">
                                    <span class="icon-trash"></span> Elimina
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Nessuno studente trovato</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="card-footer">
        <?php echo $this->pagination->getListFooter(); ?>
    </div>
</div>
