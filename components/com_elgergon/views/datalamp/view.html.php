<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 require JPATH_COMPONENT_SITE . '/views/plugins.php';
 /**
  * Customer Item and and associated projects list html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewDataLamp extends ItemViewEditable
{
    public function render () {
        $this->set1 = $this->data->set1;
        $this -> secs = $this -> getSecs($this -> set1);
        $this -> cost = $this -> data -> costs[0] -> cost;
        $this -> yearProfit = $this -> data -> costs[0] -> oldWattCost - $this -> data -> costs[0]  -> newWattCost;
        $this -> earnPerc = ($this -> cost == 0 ? 0 : number_format(round($this -> yearProfit / $this -> cost, 2), 2, ',', '.'));
        $this->dataProjectHead = $this->data->projectHead;
        $this->photos = $this->data->photos;
        $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject') . "#projectSteps");
        $this->linksTexts[1] = '';
        $this->linksUrls[1] = '';
        $doc = JFactory::getDocument();
        Plugins::getPluginsFiles($doc);
        return parent::render();
    }
    
    protected function getGoToEditScript()
    {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['id'] . '&idProjectState=' . $this->state->get('idProjectState') . '&idProject=' . $this->state->get('idProject'). '&view=' . $this->basicData['view'] . 'edit" ;}';
    }
    
    private function getSecs($data)
    {
        $secs = [];
        $lSec = '';
        foreach($data as $item):
            if($lSec !== $item['idAreaSection']):
                $secs[$item['idAreaSection']] = ['sec' => $item['areaSection'], 'data' => []];
                $lSec = $item['idAreaSection'];
            endif;
            $secs[$lSec]['data'][] = ['oldLamp' => $item['oldLamp'], 'code' => $item['code'], 'hourperday' => $item['hourperday'], 'dayperyear' => $item['dayperyear'], 'oldWatt' => $item['oldWatt'], 'newWatt' => $item['newWatt'], 'lampBase' => $item['lampBase'], 'quantity' => $item['quantity']];
        endforeach;
        unset($item);
        return $secs;
    }
}