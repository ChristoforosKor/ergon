<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
    jimport('joomla.filesystem.file');
 /**
  * Photos save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelJobDealDelete extends ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);  
        $this->tables['jobdeal']->load($state->get('id'));
        $idProject = $this->tables['jobdeal']->idProject;
        $res = $this->tables['jobdeal']->delete();
        if(!$res)
        {
             $state->set('errors', $this->tables['jobdeal']->getErrors());
        }
        $state->set('idProject', $idProject);
      //  parent::setState($state);
    }
}
