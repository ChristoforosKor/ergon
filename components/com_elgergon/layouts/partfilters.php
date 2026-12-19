<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * filters partial layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
 $doc = JFactory::getDocument();
 $doc->addStyleSheet("media/com_elgergon/css/magicsuggest-1.3.1.css");
 $doc->addStyleSheet("media/com_elgergon/css/site.stylesheettf.css");
 $doc->addStyleSheet("media/com_elgergon/css/bootstrap-datetimepicker.min.css");
 $doc->addStyleSheet("media/com_elgergon/css/site.filters.css");
 
 $filters = DataUtils::getFiltersData();
?>
    <div class="form no-print filters" >
        <form action="<?php echo $this->commonUrl . '&view=' . $this->basicData['view'] ?>" method="post">
              <?php
                echo $this->forms['filters']->getInput('isSubmited');
                echo JHtml::_('form.token');  
                ?>
            <fieldset class="c3 three-columns">
                <legend><?php echo JText::_('COM_ELGERGON_SEARCH_FILTERS') ?></legend>
                    <div class="elg-column">
                        <?php if($implementationDates == 1): ?>
                        <div class="formelm date-picker">
                            <?php echo $this->forms['filters']->getLabel('implementationDateFromVisible'); ?>
                            
                            <div class="input-append date" id="paymentDateFromHolder"    data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="implementationDateFrom" >
                                <input type="text" readonly="readonly" value="<?php echo CommonUtils::getDateFormated($filters->implementationDateFrom); ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            <input type="hidden" value="<?php echo CommonUtils::getDateFormated($filters->implementationDateFrom, 'Y-m-d'); ?>" name="implementationDateFrom" id="implementationDateFrom" />
                         </div>
                         
                        <div class="formelm date-picker">
                            <?php echo $this->forms['filters']->getLabel('implementationDateToVisible'); ?>
                            <div id="paymentDateToHolder" class="input-append date" data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="implementationDateTo">
                                
                                <input type="text"  readonly="readonly" value="<?php echo CommonUtils::getDateFormated($filters->implementationDateTo); ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            <input size="16" type="hidden" value="<?php echo CommonUtils::getDateFormated($filters->implementationDateTo, 'Y-m-d') ?>" name="implementationDateTo" id="implementationDateTo"/>
                        </div>
                        
                        <?php endif; ?>
                        
                        <?php if($paymentDates == 1): ?>
                        <div class="formelm date-picker">
                            <?php echo $this->forms['filters']->getLabel('paymentDateFromVisible'); ?>
                            
                            <div class="input-append date" id="paymentDateFromHolder"    data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="paymentDateFrom" >
                                <input type="text" readonly="readonly" value="<?php echo CommonUtils::getDateFormated($filters->paymentDateFrom); ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            <input type="hidden" value="<?php echo CommonUtils::getDateFormated($filters->paymentDateFrom, 'Y-m-d'); ?>" name="paymentDateFrom" id="paymentDateFrom" />
                         </div>
                         
                        <div class="formelm date-picker">
                            <?php echo $this->forms['filters']->getLabel('paymentDateToVisible'); ?>
                            <div id="paymentDateToHolder" class="input-append date" data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="paymentDateTo">
                                
                                <input type="text"  readonly="readonly" value="<?php echo CommonUtils::getDateFormated($filters->paymentDateTo); ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            <input size="16" type="hidden" value="<?php echo CommonUtils::getDateFormated($filters->paymentDateTo, 'Y-m-d') ?>" name="paymentDateTo" id="paymentDateTo"/>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="elg-column">
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idCustomer');  ?>
                            <div id="idCustomerHolder"></div>
                            <?php /**  . ' ' . $this->forms['filters']->getInput('customer') **/ ;?>
                        </div>
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idProject') ; ?>
                            <?php /**. ' ' . $this->forms['filters']->getInput('idProject') **/ ;?>
                            <div id="idProjectHolder"></div>
                        </div>
                    </div>
                    <div class="elg-column">
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idProjectType') . ' ' . $this->forms['filters']->getInput('idProjectType') ;?>
                        </div>
                        <?php if($showMaterial ==1): ?>
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idMaterial') . ' ' . $this->forms['filters']->getInput('idMaterial') ;?>
                        </div>
                        <?php endif; ?>
                        <?php if($showTelephone ==1): ?>
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('telephone') . ' ' . $this->forms['filters']->getInput('telephone') ;?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="clearfix"></div>
                    <div class="elg-column">
                       <div class="formelm">
                            <label>&nbsp;</label>
                            <button class="btn btn-primary"><?php echo JText::_('COM_ELGERGON_SEARCH') ?></button>
                        </div>
                    </div>
            </fieldset>
        </form>
    </div>
<script type="text/javascript" src="media/com_elgergon/js/magicsuggest-1.3.1.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>
<script type="text/javascript">
    jQuery(document).ready(function(){
        
        jQuery('.date-picker .date').datetimepicker(
        {
           todayHighlight: true,
           language: 'el',
           startView: 2,
           minView: 2,
           autoclose: true,
           forceParse: 0
        });
        
       
        var msC = jQuery('#idCustomerHolder').magicSuggest({
            id: 'idCustomer',
            name: 'idCustomer',
            expandOnFocus: true,
            required: false,
            valueField: 'id',
            displayField: 'fullname',
            maxSelection: 1,
            selectionPosition: 'inner',
          
            blur: function(item){
                item.collapse();
            }
        });
        jQuery(msC).on('selectionchange', function(event, combo, selection){
            if(selection.length > 1){    
                combo.removeFromSelection(selection[0], true);
                combo.collapse();
            }
        });
        getSearchData("index.php?option=com_elgergon&view=customers&format=json&controller=ajaxproxy", msC, '<?php echo $filters->idCustomer ?>');
        
        var msP = jQuery('#idProjectHolder').magicSuggest({
            id: 'idProject',
            name: 'idProject',
            expandOnFocus: true,
            required: false,
            valueField: 'id',
            displayField: 'id',
            maxSelection: 1,
            selectionPosition: 'inner',
            
            blur: function(item){
                item.collapse();
            }
        });
        
         var msPS = jQuery('#idProjectStepHolder').magicSuggest({
            id: 'idProjectStep',
            name: 'idProjectStep',
            expandOnFocus: true,
            required: false,
            valueField: 'id',
            displayField: 'projectStep',
            maxSelection: 1,
            selectionPosition: 'inner',
            blur: function(item){
                item.collapse();
            }
        });
        getSearchData("index.php?option=com_elgergon&view=projectsteps&format=json&controller=ajaxproxy", msPS, '<?php echo $filters->idProjectStep ?>')
        
        jQuery(msP).on('selectionchange', function(event, combo, selection){
            if(selection.length > 1){    
                combo.removeFromSelection(selection[0], true);
                combo.collapse();
            }
        });
        getSearchData("index.php?option=com_elgergon&view=projects&format=json&controller=ajaxproxy&data[order]=id", msP, '<?php echo $filters->idProject ?>')

        
        function getSearchData(url, target, initVal) {
            jQuery.getJSON(url, function(data){
               
                target.setData(data);
                target.setValue([initVal]);
            });
            target.clear(true);
        }
    });

</script>