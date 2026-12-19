<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  * @version 1.0
  * 
  */
class ElgergonControllerAfterSalesStampedFloorEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            
            $this->submitedValues = array(
            
            'id'=> array('INT', 0, array(), 'aftersalesstampedfloor'),
            'idBeto'=> array('INT', 0, array(), 'aftersalesstampedfloor'),     
            'idGarbiloBeto'=> array('INT', 0, array(), 'aftersalesstampedfloor'),     
            'isShipmentPhotoOk'=> array('INT', 0, array(), 'aftersalesstampedfloor'),
            'betonQuantity'=> array('FLOAT', 0, array(), 'aftersalesstampedfloor'),
            'fiberQuantity'=> array('FLOAT', 0, array('upper','nogreekaccent'), 'aftersalesstampedfloor'),
            'dilution'=> array('FLOAT', 0, array(), 'aftersalesstampedfloor'),     
            'tempereratureBeton'=> array('FLOAT', 0, array(), 'aftersalesstampedfloor'),     
            'temperatureFinishing'=> array('FLOAT', 0, array(), 'aftersalesstampedfloor'),
            'moistureDuringFinish'=> array('STRING', '', array('upper', 'nogreekaccent'), 'aftersalesstampedfloor'),
            'timeBetweenWashAndFinish'=> array('STRING', '', array('upper', 'nogreekaccent'), 'aftersalesstampedfloor'),
            'idJointDimension'=> array('INT', 0, array(), 'aftersalesstampedfloor'),     
            'isOpticalVisual'=> array('BOOLEAN', 0, array(), 'aftersalesstampedfloor'),
            'isSignPlacedOk'=> array('BOOLEAN', 0, array(), 'aftersalesstampedfloor'),
            'idGarbagePlace'=> array('INT', 0, array(), 'aftersalesstampedfloor'),
            'idProjectState'=> array('INT', 0, array(), 'aftersalesstampedfloor')
        );
      
        
    }
    
  
    
    protected function setRedirect()
    {
        
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') , false);
        }
        else {

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=project&id=' . $state->get('idProject') . '#projectSteps', false);
        }
    }
}
?>
