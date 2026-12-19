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
  * File edit html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewFileEdit extends ItemViewFormsSubmitable
{
    public function render () {
        $this -> linksUrls[0] = JRoute::_($this -> commonUrl . '&view=proposals&idProject=' . $this -> basicData['idProject'] . '&idProjectState=' . $this -> basicData['idProjectState']);
        $this -> dataProjectHead = $this->data->projectHead;
        $this -> formsActions['proposal'] .= '&idProject=' . $this -> basicData['idProject'] . '&idProjectState=' . $this -> basicData['idProjectState']; 
        return parent::render();
    }
}