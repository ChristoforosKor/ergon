<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Project edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */

?>

<div class="elg">
    <?php 'partprojecthead.php'; ?>
 
   
    <div class="formelm">
        <span class="elg-label">
            <?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_START_DATE') ?>
        
        :  <?php echo $this->implementationDate ?></span>
    </div>
    <div class="clearfix">&nbsp;</div>
            <table class="table table-bordered table-condensed">
                <caption><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_PERSONEL_SELECTED'); ?></caption>
                <thead>
                    <tr>
                        <th><?php echo JText::_('COM_ELG_ID');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_FULLNAME');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_PERSONNEL_SPECIALITY');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_ROLE');?></th>
                        
                    </tr>
                    <?php
                        $htmlIndex = 0;
                        require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
                    ?>
                </thead>
                <?php foreach($this->data->personnel as $item): ?>
                <tr>
                    <td><?php echo $item->id; ?></td>
                    <td><?php echo $item->fullname; ?></td>
                    <td><?php echo $item->personnelspeciality; ?></td>
                    <td><?php echo $item->projectRole; ?></td>
                    
                    
                </tr>
                <?php endforeach; ?>
            </table>
    
    <div class="clearfix">&nbsp;</div>
     <table class="table table-bordered table-condensed">
                <caption><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_MATERIAL_SELECTED'); ?></caption>
                <thead>
                    <tr>
                        <th><?php echo JText::_('COM_ELG_ID');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_MATERIAL');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_UNIT');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_UNIT_PRICE');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_QUANTITY');?></th>
                        <th><?php echo JText::_('COM_ELGERGON_COST');?></th>
                        
                    </tr>
                    <?php
                        $htmlIndex = 1;
                        require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
                    ?>
                </thead>
                <?php $sc =0; foreach($this->data->material as $item): ?>
                <tr>
                    <td><?php echo $item->id; ?></td>
                    <td><?php echo $item->material; ?></td>
                    <td><?php echo $item->materialunit; ?></td>
                    <td class="right" ><?php echo number_format($item->unitPrice, 2, ",", "."); ?></td>
                    <td class="right" ><?php echo number_format($item->quantity, 2, ",", ".");; ?></td>
                    <td class="right" ><?php echo number_format($item->cost, 2, ",", ".");; ?></td>
                    
                </tr>
                <?php
                    $sc += $item->cost;
                    endforeach; ?>
                <tr>
                    <th colspan="5"><?php echo JText::_('COM_ELGERGON_SUM'); ?></th>
                    <td  class="right" ><?php echo number_format($sc,2,",",".") ?></td>
                  
                </tr>
            </table>
    <form action="<?php echo $this->commonUrl . '&controller=implementationeditsave&idProject=' . $this->basicData['idProject'] .'&idProjectState=' . $this->basicData['idProjectState'] ?>"  method="post">
        <input type="hidden" value="1" name="isComplete" />
        <?php
         echo JHtml::_('form.token'); 
        $htmlIndex = 2;
        require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php';
    ?>
    </form>
   
</div>