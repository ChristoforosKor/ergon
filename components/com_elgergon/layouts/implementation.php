<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 //require_once JPATH_COMPONENT_SITE. '/libraries/tbs/tbs_plugin_aggregate.php';
 /**
  * Project edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
//$uGroups = JFactory::getApplication()->getUserState("com_elgergon.user_groups");

?>

<div class="elg">
    <?php include dirname(__FILE__) . '/partprojecthead.php'; ?>
 
    
    <div class="formelm">
        <span class="elg-label">
            <?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_DATE_MATERIAL') ?>
        
            :  <?php echo $this->implementationDate ?></span>
    </div>
   
    <div class="clearfix">&nbsp;</div>
  
    <?php if($this->showPersonnel == 1 ) : ?>
        <div class="clearfix">&nbsp;</div>
        <table class="table table-bordered table-condensed">
                <caption><?php echo JText::_('COM_ELGERGON_SELECT_PERSONNEL'); ?></caption>
                <thead>
                    <tr>
                        <th><?php echo JText::_('COM_ELG_ID');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_FULLNAME');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_DAYS');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_DAY_OVERDUE');?></th>      
                     
                    </tr>
                    <?php
                       if( in_array(13, $this->uGroups) || in_array(12, $this->uGroups)) : 
                            $htmlIndex = 0;
                            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
                        endif;
                    ?>
                </thead>
                <?php foreach($this->personnel as $item): ?>
                <tr>
                    <td><?php echo $item['id']; ?></td>
                    <td><?php echo $item['externalPartner']; ?></td>
                    <td><?php echo $item['payday']; ?></td>
                    <td><?php echo $item['overdue']; ?></td>
                </tr>
                <?php endforeach; ?>
        </table>
    <?php endif; ?>
    <div class="clearfix">&nbsp;</div>
    <?php
        
        $tbs = new clsTinyButStrong;
        //$tbs->PlugIn(TBS_INSTALL,TBS_AGGREGATE);

        $tLabels = array('aa'=>JText::_('COM_ELG_AA'), 'id'=>JText::_('COM_ELG_ID'), 'edit'=>JText::_('COM_ELGERGON_EDIT_VECHILE_LOAD'), 'add'=>JText::_('COM_ELGERGON_ADD_DEPARTURE'), 'delpacket'=>JText::_('COM_ELGERGON_DEL_PACKET'), 'material'=>JText::_('COM_ELGERGON_MATERIAL'), 'unit'=>JText::_('COM_ELGERGON_UNIT'),
            'unitPrice'=>JText::_('COM_ELGERGON_UNIT_PRICE'), 'quantity'=>JText::_('COM_ELGERGON_QUANTITY'), 'cost'=>JText::_('COM_ELGERGON_COST'),
            'vechile'=>JText::_('COM_ELGERGON_VECHILE'), 'departure'=>JText::_('COM_ELGERGON_VECHILE_DEPARTURE'), 'partsum'=>JText::_('COM_ELGERGON_PART_SUM'), 'sum'=>JText::_('COM_ELGERGON_TOTAL_SUM'),
            'returntoproject'=>JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT'), 'departuretype'=>JText::_('COM_ELGERGON_DEPARTYRE_TYPE'));
        
        if( in_array(13,$this->uGroups) || in_array(14, $this->uGroups)  || in_array(12, $this->uGroups))
        {
            $tmpl = JPATH_COMPONENT_SITE .'/layouts/implementation_material.html';
        }
        else 
        {
            $tmpl = JPATH_COMPONENT_SITE .'/layouts/implementation_material_unprivileged.html';
        }
        
        $tbs->LoadTemplate($tmpl);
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
                if($i > 0)
                {
                    $this->data->material[$i]->partTotal = $this->data->material[$i-1]->partTotal + $this->data->material[$i]->cost;               
                }
                else 
                {
                    $this->data->material[$i]->partTotal = $this->data->material[$i]->cost;               
                }
            }
            $materialTotal += $this->data->material[$i]->cost;
        }
        $tbs->mergeBlock('b2', $this->data->material);
        $f= array('addlink'=>$this->commonUrl. '&view=implementationedit&idImplementation=' .$this->data->implementation->id . '&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'],
            'editlink2'=> $this->commonUrl. '&view=implementationedit&idImplementation=' . $this->data->implementation->id .'&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'], 
            'materialtotal'=>$materialTotal, 
            'returnlink'=> $this->linksUrls[2],
            'dellink'=>$this->linkToDelete);
        $tbs->mergeField('f', $f);
        
        $tbs->Show(TBS_OUTPUT);
   
        ?>
</div>