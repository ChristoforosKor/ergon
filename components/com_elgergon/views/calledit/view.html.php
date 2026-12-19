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
  * Call edit html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewcalledit extends ItemViewFormsSubmitable{
    public function render() {
          $this->forms['call']->setValue('idProjectState', null, $this->basicData['idProjectState']);
          $this->formsActions['call'] = $this->formsActions['call'] . '&idProject=' . $this->basicData['idProject'];
          $this->dataProjectHead = $this->data->projectHead;
          $this->linksUrls[0] =  $this->commonUrl .'&view=call&id=' . $this->basicData['id'] . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] ; 
//          if($this->basicData['id'] == 0)
//          {
//              
//          }
          return parent::render();
      }
  }
 ?>