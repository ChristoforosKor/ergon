<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves customers's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerEnergyInspectorEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'energyinspector'),
            'idRegistry'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespaces'), 'energyinspector'),
            'inspectorAddress'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespaces'), 'energyinspector'),
            'inspectorName'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespaces'), 'energyinspector'),
            'inspectorPhone'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespaces'), 'energyinspector'),
            'inspectorEmail'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespaces'), 'energyinspector'),
            'licenceBuildings'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespaces'), 'energyinspector'),
            'licenceClima'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespaces'), 'energyinspector'),
            'isBasedHere'=> array('INT', 0, array(), 'energyinspector'),
            'idCounty'=> array('INT', 0, array(), 'energyinspector')            
        );
        parent::__construct($input, $app);
    }
    
    protected function setRedirect()
    {
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
           // $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $state->get('controller')) . '&id=' . $state->get('id'), false);
            echo new JResponseJson($errors);
        }
        else {
            // $this->redirectUrl = JRoute::_($this->commonUrl . '&view=' . str_replace('editsave', '', $state->get('controller')) . '&id=' . $state->get('id'), false);
            echo new JResponseJson($state->get('results'));
        }
        exit();
    }
}
?>
