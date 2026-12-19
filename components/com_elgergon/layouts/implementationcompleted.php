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
    <?php require 'partprojecthead.php'; ?>
<form action="<?php echo $this->commonUrl . '&controller=implementationcompleteeditsave&idProject=' . $this->basicData['idProject'] .'&idProjectState=' . $this->basicData['idProjectState'] ?>"  method="post" id="projectForm"> 
    <input type="hidden" value="0" name="isComplete" id="isComplete"/>
    <input type="hidden" value="<?php echo $this->data->implementation->implementationDate ?>" name="stateDate" id="stateDate"/>
    <input type="hidden" value="<?php echo $this->data->implementation->id ?>" name="idImplementation" id="id"/>
    
   
    
    <?php echo JHtml::_('form.token');  ?>
    <div class="formelm">
        <span class="elg-label">
            <?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_DATE_DETAIL') ?>
        
        :  <?php echo $this->implementationDate ?></span>
    </div>
    <div class="clearfix">&nbsp;</div>
   
       <?php 
            require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
            $data = $this->personnel;
            $b1 = array();
            $b2 = array();
            foreach($data as $item)
            {
                if($item['ro'] == 0)
                {
                    $b1[] = $item;
                }
                else
                {
                    $b2[] = $item;
                }
            }
            unset($item);
            if(count($data) > 0):
            $TBS = new clsTinyButStrong;
            $TBS->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/implementationpersonnellistedit_tmpl.html');
            $TBS->MergeField('l', $this->labels);
            $TBS->MergeBlock('b1', $b1);
            $TBS->MergeBlock('b2', $b2);
            
            $TBS->Show(TBS_OUTPUT); 
            endif;
        ?>
    <div class="clearfix">&nbsp;</div>
    <table class="table table-bordered table-condensed">
        <caption><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_MATERIAL_RETURN'); ?></caption>
        <thead>
            <tr>
                <th><?php echo JText::_('COM_ELGERGON_CODE_SHORT_UCASE');?></th>
                <th><?php echo JText::_('COM_ELGERGON_MATERIAL');?></th>
                <th><?php echo JText::_('COM_ELGERGON_UNIT');?></th>
                <!-- th>< ? php echo JText::_('COM_ELGERGON_UNIT_PRICE');?></th -->
                <th><?php echo JText::_('COM_ELGERGON_QUANTITY');?></th>
                <!-- th>< ? php echo JText::_('COM_ELGERGON_COST');?></th -->
                <th><?php echo JText::_('COM_ELGERGON_RETURNS_PLURAL');?></th>
            </tr>
        </thead>
        
        <tbody>
                <?php $sc =0; foreach($this->data->material as $item): ?>
                <tr>
                    <td><?php echo $item->code; ?></td>
                    <td><?php echo $item->material; ?></td>
                    <td><?php echo $item->materialunit; ?></td>
                    <!-- td class="right" >< ? php echo number_format($item->unitPrice, 2, ",", "."); ?></td -->
                    <td class="right" ><?php echo number_format($item->quantity, 2, ",", ".");; ?></td>
                    <!-- td class="right" >< ? php echo number_format($item->cost, 2, ",", ".");; ?></td -->
                    <td ><input type="text" name="returnmaterial[]" value="0" class="right" /><input type="hidden" name="returnmaterialid[]" value="<?php echo $item->id ?>" class="right" /><input type="hidden" name="returnmaterialunitprice[]" value="<?php echo $item->unitPrice; ?>" class="right" /></td>
               </tr>
               <?php
                    $sc += $item->cost;
                    endforeach; 
                ?>
               
        </tbody>
    </table>
        <div>
                    <button type="button" class="btn-primary" onclick="stepCompleted()" >
                        <?php echo $this->finishButtonText ; ?>
                    </button>
                    <button  class="btn" style="margin-left:2em">
                        <?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_DAY_COMPLETE'); ?>
                    </button>
                
                    
                    
                    <a class="btn pull-right" href="<?php echo $this->commonUrl ?>&view=project&id=<?php echo $this->basicData['idProject']; ?>&idProjectState=<?php echo $this->basicData['idProjectState']  ?>#projectSteps" >
                        <?php echo JText::_('COM_ELG_CANCEL'); ?>
                    </a>
                
        </div>
    </form>
   
</div>
<script type="text/javascript">
    function stepCompleted(){
        jQuery('#isComplete').val(1);
        jQuery('#projectForm').submit();
    }
    jQuery(document).ready(function(){
         jQuery("#projectForm").validationEngine();
    });
</script>