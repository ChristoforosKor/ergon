<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave2.php';
    jimport('joomla.filesystem.file');
 /**
  * Photos save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelAppointmentDelete extends ModelSave2
 { 
    function setState(JRegistry $state) {
        parent::setState($state);  
        $this->tables['projects_projectsstates']->load($state->get('id'));
        $idProject = $this->tables['projects_projectsstates']->idProject;
        $res = $this->tables['projects_projectsstates']->delete();
        if(!$res)
        {
             $state->set('errors', $this->tables['projects_projectsstates']->getErrors());
        }
        $state->set('idProject', $idProject);
    }
}
