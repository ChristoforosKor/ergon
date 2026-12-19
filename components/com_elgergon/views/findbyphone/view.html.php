<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 /**
  * Find customer by phone number.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewFindByPhone extends ItemViewFormsSubmitable
{
     public function render() {
         $forms = $this->state->get('forms');
         $this->buttonsTexts[0] = JText::_('COM_ELG_FIND');
         unset($this->linksUrls[0]);
         return parent::render();
     }
}
 ?>