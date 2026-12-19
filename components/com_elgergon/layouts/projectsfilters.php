<?php
/*------------------------------------------------------------------------
# com_elgergon: e-logism's project managment.
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
defined('_JEXEC') or die('Restricted access');

 $doc = JFactory::getDocument();
 $doc->addStyleSheet("media/com_elgergon/css/magicsuggest-1.3.1.css");
 $doc->addStyleSheet("media/com_elgergon/css/site.stylesheettf.css");
 $doc->addStyleSheet("media/com_elgergon/css/bootstrap-datetimepicker.min.css");
 $doc->addStyleSheet("media/com_elgergon/css/site.filters.css");
 
 $filters = DataUtils::getFiltersData();
 if (isset( $search2ErgonEdit) )
 {
     $ergonFormPost = $this->currentUri->current() . '?' . $this->currentUri->buildQuery($this->queryVars);
 }
 else
 {
     $ergonFormPost = '/index.php?option=com_elgergon&view=projects&Itemid=113';
 }
?>
     <div class="form no-print filters" >
        <form action="<?php echo $ergonFormPost; ?>" method="post">
              <?php
                echo $this->forms['filters']->getInput('isSubmited');
                echo JHtml::_('form.token');  
                ?>
            <fieldset class="c3 three-columns">
                <legend><?php echo JText::_('COM_ELGERGON_SEARCH_FILTERS') ?></legend>
                <?php if(!isset($isPhoneSearch)) : ?>
                    <div class="elg-column">
                        <div class="formelm date-picker">
                            <label><?php echo JText::_('COM_ELGERGON_STEP_DATE_FROM'); ?></label>
                            
                            <div class="input-append date" id="currentDateFromHolder"    data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="currentDateFrom" >
                                <input type="text" readonly="readonly" value="<?php echo ( $filters -> currentDateFrom != '' ?   CommonUtils::getDateFormated($filters -> currentDateFrom): ''); ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            <input type="hidden" value="<?php echo ($filters -> currentDateFrom != '' ? CommonUtils::getDateFormated($filters -> currentDateFrom, 'Y-m-d') : ''); ?>" name="currentDateFrom" id="currentDateFrom" />
                         </div>
                         
                        <div class="formelm date-picker">
                             <label><?php echo JText::_('COM_ELGERGON_STEP_DATE_TO'); ?></label>
                            <div id="currentDateToHolder" class="input-append date" data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="currentDateTo">
                                
                                <input type="text"  readonly="readonly" value="<?php echo ($filters -> currentDateTo != '' ? CommonUtils::getDateFormated($filters -> currentDateTo) : ''); ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            <input size="16" type="hidden" value="<?php echo ($filters -> currentDateTo != '' ? CommonUtils::getDateFormated($filters -> currentDateTo, 'Y-m-d') : '') ?>" name="currentDateTo" id="currentDateTo"/>
                        </div>
                      
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idProjectStep') ; ?>
                            <div id="idProjectStepHolder"></div>
                        </div>
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idFinancialProgram') . ' ' . $this->forms['filters']->getInput('idFinancialProgram') ;?>
                        </div>
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('delay') . ' ' . $this->forms['filters']->getInput('delay') ;?>
                        </div>
                    </div>
                <?php endif; ?>
                    <div class="elg-column">
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idCustomer');  ?>
                            <div id="idCustomerHolder"></div>
                        </div>
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('telephone') . ' ' . $this->forms['filters']->getInput('telephone') ;?>
                        </div>
                       
                        <div class="formelm" >
                             <?php echo $this->forms['filters']->getLabel('idProjectStepState') . ' ' . $this->forms['filters']->getInput('idProjectStepState') ;?>
                        </div>
                        <div class="formelm" >
                             <?php echo $this->forms['filters']->getLabel('idProjectState') . ' ' . $this->forms['filters']->getInput('idProjectState') ;?>
                        </div>
                         <div class="formelm" >
                             <?php echo $this->forms['filters']->getLabel('idUserCreated') . ' ' . $this->forms['filters']->getInput('idUserCreated') ;?>
                        </div>
                    </div>
                    <div class="elg-column">
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idProject') ; ?>
                            <div id="idProjectHolder"></div>
                        </div>
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idProjectType') . ' ' . $this->forms['filters']->getInput('idProjectType') ;?>
                        </div>
                        <div class="formelm" >
                            <label for="idProjectMunicipality"><?php echo JText::_('COM_ELGERGON_PROJECT_CITY') ?></label>
                            <div id="idProjectMunicipalitytHolder"></div>
                        </div>
                         <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('laborYear') . ' ' . $this->forms['filters']->getInput('laborYear') ;?>
                        </div>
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
            maxSelection: 2,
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
            maxSelection: 2,
            selectionPosition: 'inner',
            
            blur: function(item){
                item.collapse();
            }
        });
        jQuery(msP).on('selectionchange', function(event, combo, selection){
            if(selection.length > 1){    
                combo.removeFromSelection(selection[0], true);
                combo.collapse();
            }
        });
        getSearchData("index.php?option=com_elgergon&view=projects&format=json&controller=ajaxproxy&data[order]=id", msP, '<?php echo $filters->idProject ?>');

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

        var msmp =jQuery('#idProjectMunicipalitytHolder').magicSuggest({
        id: 'idProjectMunicipality',
        name: 'idProjectMunicipality',
       
        expandOnFocus: true,
        required: true,
        valueField: 'id',
        displayField: 'municipality',
        maxSelection: 2,
        selectionPosition: 'inner',
        blur: function(item){
            item.collapse();
        }
    });
     jQuery(msmp).on('selectionchange', function(event, combo, selection){
            if(selection.length > 1){    
                combo.removeFromSelection(selection[0], true);
                combo.collapse();
            }
        });
    getSearchData("index.php?option=com_elgergon&view=municipalities&format=json&controller=ajaxproxy", msmp, '<?php echo $filters->idProjectMunicipality ?>');
    /**
    var msmc =jQuery('#idCustomerMunicipalityHolder').magicSuggest({
        id: 'idCustomerMunicipality',
        name: 'idCustomerMunicipality',
       
        expandOnFocus: true,
        required: true,
        valueField: 'id',
        displayField: 'municipality',
        maxSelection: 2,
        selectionPosition: 'inner',
        blur: function(item){
            item.collapse();
        }
        
    });
   
     jQuery(msmc).on('selectionchange', function(event, combo, selection){
            if(selection.length > 1){    
                combo.removeFromSelection(selection[0], true);
                combo.collapse();
            }
        });
    getSearchData("index.php?option=com_elgergon&view=municipalities&format=json&controller=ajaxproxy", msmc, '<?php echo $filters->idCustomerMunicipality ?>');
     **/
 });
    
    function getSearchData(url, target, initVal) {
            jQuery.getJSON(url, function(data){
               
                target.setData(data);
                target.setValue([initVal]);
            });
            target.clear(true);
        }
</script>