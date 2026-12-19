<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 /**
  * Project Item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

class elgergonViewImplementationCompleted extends ItemViewEditable
{
    public function render () {
        JHtml::script('media/com_elgergon/js/jquery.validationEngine.js');
        JHtml::script('media/com_elgergon/js/jquery.validationEngine-el.js');
        JHTML::Stylesheet("media/com_elgergon/css/validationEngine.jquery.css");
        $inp = JFactory::getApplication()->input;
        $this->isReadOnly = $inp->getInt('ro',0);
        if($this->isReadOnly == 1) 
        {
            $this->personnel = $this->data->personnel;
        }
        else 
        {
            $this->personnel = $this->data->personnelAvailable;
            $this->labels =  array('date'=>JText::_('COM_ELGERGON_DATE')
                    , 'partner'=>JText::_('COM_ELGERGON_PARTNER')
                    , 'project'=>JText::_('COM_ELGERGON_PROJECT')
                    , 'days'=>JText::_('COM_ELGERGON_DAYS')
                    , 'overdue'=>JText::_('COM_ELGERGON_DAY_OVERDUE'));
        }
        
        $iDate = $this->data->implementation->implementationDate;
       
        $this->implementationDate = ($iDate != ''?  JHTML::_('date', $iDate,  JText::_('DATE_FORMAT_LC1')) :''); // CommonUtils::getDateFormated($iDate, 'D d / m/ Y') : '');
        
        $this->finishButtonText = ($this->data->isOnFinalStep ? JText::_('COM_ELGERGON_IMPLEMENTATION_PROJECT_COMPLETE') :  JText::_('COM_ELGERGON_IMPLEMENTATION_STEP_COMPLETE') . $this->data->implementation->projectStep);

        $this->colspans[0] = 5;
        $this->dataProjectHead = $this->data->projectHead;
        return parent::render();
    }
    
     public function getGoToEditScript() {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&view=implementationpersonneledit&idImplementation=' . $this->data->implementation->id .'&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&ret=implementationreform";}';
    }  
   
   
  
}
 ?>