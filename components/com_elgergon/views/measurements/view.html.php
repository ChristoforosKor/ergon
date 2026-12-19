<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 
 /**
  * measurements view .
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewMeasurements extends ItemViewEditable
{
    public function render () {
        $this->colspans[0] = "2";
        $this->dataProjectHead = $this->data->projectHead;
        $this->photos = $this->data->photos;
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject'));
        $script = ' function goToItemEdit1(){ location.href = "' . $this->commonUrl . 'view=measurementsedit&&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject']  . '&idStep=' . $this->basicData['idStep'] . '"}';
        $doc = JFactory::getDocument();
        $doc->addScriptDeclaration($script);
        //Plugins::getPluginsFiles($doc);
        switch($this->dataProjectHead->idProjectType)
        {
            case 1: $this->setLayout('datathermaldomameasurements');
            break;
            case 2 : $this->setLayout('measurementsthermalface');
            break;
            case 5: $this->setLayout('measurementsgutter.php');
            break;
            case 9:
            case 6: $this->setLayout('datadryasphalticmeasurements');
            break;
            case 7: $this->setLayout('measurementsfloorelevation');
            break;
            case 8: $this->setLayout('measurementsstamped');
            break;
            case 15: $this->setLayout('measurementsvatodoma');
        }
        return parent::render();
    }
    
    protected function getGoToEditScript()
    {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['id'] . '&idProjectState=' . $this->state->get('idProjectState') . '&idProject=' . $this->state->get('idProject'). '&view=' . $this->basicData['view'] . 'edit" ;}';
    }
    
    
}
 ?>