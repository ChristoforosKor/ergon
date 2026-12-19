<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 /**
  * Proposal layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
  
  $tbs = new clsTinyButStrong;
  //$tbs->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/implementation_material_packet_item.html');
  $tLabels = array('aa'=>JText::_('COM_ELG_AA'), 'id'=>JText::_('COM_ELG_ID'), 'edit'=>JText::_('COM_ELGERGON_EDIT_VECHILE_LOAD'), 'add'=>JText::_('COM_ELGERGON_ADD_DEPARTURE'), 'delpacket'=>JText::_('COM_ELGERGON_DEL_PACKET'), 'material'=>JText::_('COM_ELGERGON_MATERIAL'), 'unit'=>JText::_('COM_ELGERGON_UNIT'),
            'unitPrice'=>JText::_('COM_ELGERGON_UNIT_PRICE'), 'quantity'=>JText::_('COM_ELGERGON_QUANTITY'), 'cost'=>JText::_('COM_ELGERGON_COST'),
            'vechile'=>JText::_('COM_ELGERGON_VECHILE'), 'departure'=>JText::_('COM_ELGERGON_VECHILE_DEPARTURE'), 'partsum'=>JText::_('COM_ELGERGON_PART_SUM'), 'sum'=>JText::_('COM_ELGERGON_TOTAL_SUM'),
            'returntoproject'=>JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT'), 'departuretype'=>JText::_('COM_ELGERGON_DEPARTYRE_TYPE'));
        $tbs->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/implementation_material_packet_item.html');
        $tbs->MergeField('l', $tLabels);
        $cnt = count($this->data->material);
        $lastVechile = '';
       
        $materialTotal = 0;
        for($i= 0; $i < $cnt; $i++)
        {
            $this->data->material[$i]->cost = $this->data->material[$i]->quantity * $this->data->material[$i]->unitPrice;
            if($lastVechile !=  $this->data->material[$i]->vechile)
            {
                $this->data->material[$i]->partTotal = $this->data->material[$i]->cost;
                $lastVechile =  $this->data->material[$i]->vechile;
            }
            else
            {
                $this->data->material[$i]->partTotal = $this->data->material[$i-1]->partTotal + $this->data->material[$i]->cost;               
            }
            $materialTotal += $this->data->material[$i]->cost;
        }
        $tbs->mergeBlock('b2', $this->data->material);
      //  $f= array('addlink'=>$this->commonUrl. '&view=implementationedit&idImplementation=' .$this->data->implementation->id . '&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'],'editlink2'=> $this->commonUrl. '&view=implementationedit&idImplementation=' . $this->data->implementation->id .'&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'], 'materialtotal'=>$materialTotal);
      //  $tbs->mergeField('f', $f);
  ?>
<table class="table table-condensed">
       <?php  $tbs->Show(TBS_OUTPUT); ?>
</table>