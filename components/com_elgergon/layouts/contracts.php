<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 /**
  * Customers list html layout.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */
    require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
    JHtml::_('bootstrap.framework');
    JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
?>
<div class="elg">
    <?php require 'partprojecthead.php' ;
    if(!isset($this->forms['contract'])) :
    ?>
    <table class="list" >
        <thead>
            <tr>
                <td><?php echo JText::_('COM_ELGERGON_INSURRANCE_CONTRACT') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_WARRANTY_FILE') ?></td>
                <td></td>
            </tr>
        </thead>
        <?php
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
        ?>
        <tbody class="table table-bordered" >
            <?php 
                $data = $this->set1;
                if(count($this->set1) > 0 ):
                    foreach($data as $item): 
             ?>
            <tr>
                
               
                <td>
                     <?php
                        $pathP = pathinfo($item->contractFile);
                        $fileName = $pathP['filename'];
                     ?>
                    <a target="_blank" href="<?php echo $this->commonUrl; ?>&view=download&controller=downloadcontract&id=<?php echo $item->id; ?>&type=contract"  ><?php echo $fileName; ?></a>
                    
                </td>
                <td>
                     <?php
                        $pathP = pathinfo($item->warrantyFile);
                        $fileName = $pathP['filename'];
                     ?>
                    <a target="_blank" href="<?php echo $this->commonUrl; ?>&view=download&controller=downloadcontract&id=<?php echo $item->id; ?>&type=warranty" ><?php echo $fileName; ?></a>
                    
                </td>
                
                <td>
                    <ul>
                        <li>
                            <a href="<?php echo JRoute::_($this->commonUrl . '&view=contractedit&id=' . $item->id . '&idProject=' . $this->basicData['idProject'] . '&idStep=' . $this->basicData['idStep'])?>"  ><?php echo JText::_('COM_ELG_EDIT') ?></a>
                        </li>
                       
                        <li>
                            <a href="<?php echo $this->commonUrl . '&view=contractdelete&controller=controllerdelete&id=' . $item->id . '&idProject=' . $this->basicData['idProject'] .'&idProjectState=' . $this->basicData['idProjectState'] . '&model=contract&delPrev=contractdeleteitem' ?>" > <?php echo JText::_('COM_ELG_DELETE') ;?></a> 
                        </li>
                    </ul>
                    
                </td>
            </tr>
            <?php 
                endforeach; 
                    if($data[0]->stateComments != '') :
                        echo '<tr><th colspan="3" style="text-align:left" >', JText::_('COM_ELGERGON_COMMENTS') , '</th></tr></tr><td colspan="3">', $data[0]->stateComments , '</td></tr>';
                    endif;
                else :
                    echo '<tr><td colspan="3">' . JText::_('COM_ELGERGON_NO_RECORDS_FOUND') .'</td></tr>';
                endif;
            ?>
        </tbody>
    </table>
   <?php 
   endif;
   
   ?>
    <?php if(isset($this->forms['contract'])) : ?>
    <div>
        <form method="post" action="<?php echo $this->formsActions['contract'] ?>" id="adminForm">
            
            <div class="form">
               
                <legend><?php echo JText::_('COM_ELGERGON_SUPPORT_DATA'); ?></legend>
                
                    <div class="formelm" >
                       <?php echo $this->forms['contract']->getLabel('supportDate') . $this->forms['contract']->getInput('supportDate') ?>
                    </div>
                    <div class="formelm" >
                       <?php echo $this->forms['contract']->getLabel('supportDateFinish') . $this->forms['contract']->getInput('supportDateFinish') ?>
                    </div>
                    <div class="formelm" >
                       <?php echo $this->forms['contract']->getLabel('supportDateStudy') . $this->forms['contract']->getInput('supportDateStudy') ?>
                    </div>
                    <div class="formelm" >
                       <?php echo $this->forms['contract']->getLabel('cardNo') . $this->forms['contract']->getInput('cardNo') ?>
                    </div>
                    <div class="formelm" >
                       <?php echo $this->forms['contract']->getLabel('projectm2') . $this->forms['contract']->getInput('projectm2') ?>
                    </div>
                    <div class="formelm" >
                      <?php echo $this->forms['contract']->getLabel('supportYears') . $this->forms['contract']->getInput('supportYears') ?>
                    </div>
                    <div class="formelm" >
                      <?php echo $this->forms['contract']->getLabel('supportAmount') . $this->forms['contract']->getInput('supportAmount') ?>
                    </div>
                    <div class="formelm">
                        <caption><?php echo JText::_('COM_ELGERGON_SUPPORT_CONTRACT_SCHEDULΙNG'); ?></caption>
                        <table class="list">
                            <thead>
                                <tr>
                                    <th><?php echo str_replace(' ', '<br />', JText::_('COM_ELGERGON_SUGGESTED_DATE')) ?></th>
                                    <th><?php echo JText::_('COM_ELGERGON_CONTRACT_SUPPORT_WORK');?></th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <td colspan="2">
                                        <button type="button" onclick="addSupportWork()" class="btn btn-primary"  ><?php echo JText::_('COM_ELG_ADD') ?></button>
                                    
                                        <button type="button" onclick="removeSupportWork()" class="btn pull-right"  style="display:none" id="btnRemoveWork" ><?php echo JText::_('COM_ELG_DELETE') ?></button>
                                    </td>
                                </tr>
                            </tfoot>
                            <tbody id="wkb" >
                                <tr id="sw1">
                                    <td>
                                        <div class="input-append date" id="supportWorkDate1"  data-date-format="yyyy-m-d">
						<input class="span2" size="16" style="width:15em" type="text" name="supportWorkDate[]" value="" readonly="readonly" required aria-required="true" >
						<span class="add-on"><i class="icon-calendar"></i></span>
					</div>
                                    </td>
                                    <td><input type="text" name="supportWork[]" id="supportWork1" value="" style="width:30em" size="80" required aria-required="true" /></div></td>
                                </tr>
                                
                            </tbody>
                        </table>
                            
                    </div>
                    <div class="clearfix">&nbsp;</div>
                    <div class="formelm" >
                        <button class="btn btn-primary no-print validate" class="validate"><?php echo JText::_('COM_ELG_SUBMIT'); ?></button>
                    </div>
               
            </div>
        </form>
    </div>
    <script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>   
    <script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>   
    <script type="text/javascript">
        var sD= jQuery('#supportWorkDate1').datetimepicker(
           {
              todayHighlight: true,
              language: 'el',
              minuteStep: 30,
              minView: 2

           });
           
           function addSupportWork() {
               var tmpl = '<tr><td><div class="input-append date" id="supportWorkDate#"  data-date-format="yyyy-m-d"><input class="span2" size="16" style="width:15em" type="text" name="supportWorkDate[]" value="" readonly="readonly" required aria-required="true" ><span class="add-on"><i class="icon-calendar"></i></span></div></td><td><input type="text" name="supportWork[]" id="supportWork#" value="" style="width:30em" size="80" required aria-required="true" /></div></td></tr>';
               var tb = jQuery('#wkb');
               var rows = tb.children();
               var rowsNo = rows.length +1 ;
               var newRow = tmpl.replace(/#/g, rowsNo );
               tb.append(newRow);
               setDatePicker('supportWorkDate' + rowsNo);
               jQuery('#btnRemoveWork').show();
           }
           
           function setDatePicker(elmId) {
                jQuery('#' + elmId).datetimepicker(
                {
                    todayHighlight: true,
                    language: 'el',
                    minuteStep: 30,
                    minView: 2
                });
           }
           
            function removeSupportWork(){
                var tb = jQuery('#wkb');
                var rows = tb.children();
                var length = rows.length;
                if(length == 1){
                    jQuery('#btnRemoveWork').hide();
                    return;
                }
                rows[length-1].remove();
                if(length == 2) jQuery('#btnRemoveWork').hide();
            }
    </script>
    <?php endif; ?>
</div>
