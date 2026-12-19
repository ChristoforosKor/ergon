<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';

 /**
  * Customer Item and and associated projects list html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewAdvanceContract extends ItemViewFormsSubmitable
{
      public function render() {
          $doc = JFactory::getDocument();
          $doc->addStyleSheet('media/' . $this->basicData['option'] . '/css/site.stylesheettf.css');
          return parent::render();
      }
}
 ?>
