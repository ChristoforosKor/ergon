<?php
/**
 * elogism's online crm.
 * @copyright (c) 2013, e-logism
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 
 /**
  * View for editng project data.
  * @package e-logism.ergon
  * @subpackage views.projectedit
  * @author Christoforos J. Korifidis
  * 
  */

 class elgergonViewPersonnelSalariesPercentEdit extends ItemViewFormsSubmitable{
    public function render() {
        // $this->linksUrls[0] = $this->commonUrl .'&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
        unset($this->linksUrls[0]);
//        $this->colspans="5";
        $this->buttonsTexts[0] = JText::_('COM_ELG_SUBMIT');
//        $inp = JFactory::getApplication()->input;
//        $ret = $inp->getString('ret','');
        $this->paymentDate = date('Y-m-d');
        $this -> salariesPercent = $this -> data['salariesPercentPay'];
//         $doc = JFactory::getDocument();
//        $doc->addStyleSheet('media/com_elgergon/css/site.filters.css');
//        $doc->addStyleSheet('media/com_elgergon/css/site.stylesheet.css');
//        $doc->addStyleSheet('media/com_elgergon/css/site.stylesheettf.css');
//        $doc->addStyleSheet("media/com_elgergon/css/bootstrap-datetimepicker.min.css");
         $this->labels =  array('date'=>JText::_('COM_ELGERGON_DATE')
                    , 'partner'=>JText::_('COM_ELGERGON_PARTNER')
                    , 'project'=>JText::_('COM_ELGERGON_PROJECT')
                    , 'days'=>JText::_('COM_ELGERGON_DAYS')
                    , 'overdue'=>JText::_('COM_ELGERGON_DAY_OVERDUE'));        
        return parent::render();
    }
}
