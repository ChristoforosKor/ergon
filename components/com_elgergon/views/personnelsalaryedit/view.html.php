<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 
 /**
  * Data job deal edit html view.
  * @package e-logism.joolma.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewPersonnelSalaryEdit extends ItemViewFormsSubmitable{
      public function render() {
            $this->linksUrls[0] = $this->commonUrl . '&view=personnelsalaries';
            $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_PAYMENTS_LIST');
            $this->formActionToDelete = $this->commonUrl . '&view=personnelsalarydelete&controller=controllerdelete&model=personnelsalary&delPrev=personnelsalarydeleteitem&id=' . $this->basicData['id'];
            $doc = JFactory::getDocument();
            $doc->addStyleSheet('media/com_elgergon/css/site.filters.css');
            $doc->addStyleSheet('media/com_elgergon/css/site.stylesheet.css');
            $doc->addStyleSheet('media/com_elgergon/css/site.stylesheettf.css');
            
            $doc->addStyleSheet("media/com_elgergon/css/bootstrap-datetimepicker.min.css");
        return parent::render();
      }
  }
 ?>