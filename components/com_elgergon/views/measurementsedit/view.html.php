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
  * Data dry asphaltic edit html view.
  * @package e-logism.joolma.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

class elgergonViewMeasurementsEdit extends ItemViewFormsSubmitable{
   
      
    public function render() {
      
        
        
        
        $this->dataProjectHead = $this->data->projectHead;
        switch($this->dataProjectHead->idProjectType)
        {
            case 1: $this->setLayout('datathermaldomaeditmeasurements');
                break;
            case 6:
            case 9: $this->setLayout('datadryasphalticeditmeasurements');
                break;
            case 7: $this->setLayout('datafloorelevationeditmeasurements');
        }
        /**
        if($this->dataProjectHead->idProjectType ==1)
        {
                        
        }
        elseif($this->dataProjectHead->idProjectType == 6 || $this->dataProjectHead->idProjectType == 9)
        {
            
        }
         * **/
        $dbg = $this->getLayout();
        $this->formsActions['measurements'] .=  '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState']. '&idStep=' . $this->basicData['idStep'] . '&idProjectType=' . $this->dataProjectHead->idProjectType;
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject'));
        $doc = JFactory::getDocument();
        $doc->addStyleSheet('media/' . $this->basicData['option'] . '/css/site.stylesheettf.css');
        return parent::render();
    }
}
 ?>