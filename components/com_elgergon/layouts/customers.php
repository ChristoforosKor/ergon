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
 $doc = JFactory::getDocument();
 $doc->addStyleSheet("media/com_elgergon/css/magicsuggest-1.3.1.css");
 $doc->addStyleSheet("media/com_elgergon/css/site.stylesheettf.css");
 $doc->addStyleSheet("media/com_elgergon/css/bootstrap-datetimepicker.min.css");
 $doc->addStyleSheet("media/com_elgergon/css/site.filters.css");
 
 //$filters = DataUtils::getFiltersData();
?>
<div class="elg">
    <h2><?php echo JText::_('COM_ELGERGON_CUSTOMERS') ?></h2>
    <?php  /**
    <div class="form no-print filters" >
        <form action="<?php echo $this->commonUrl . '&view=' . $this->basicData['view'] ?>" method="post">
              <?php
                echo $this->forms['filters']->getInput('isSubmited');
                echo JHtml::_('form.token');  
                ?>
              <fieldset class="c3 three-columns">
                <legend><?php echo JText::_('COM_ELGERGON_SEARCH_FILTERS') ?></legend>
                    <div class="elg-column">
                        
                       
                        
                        <div class="formelm date-picker">
                            <label><?php echo JText::_('COM_ELGERGON_STEP_DATE_FROM'); ?></label>
                            
                            <div class="input-append date" id="currentDateFromHolder"    data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="currentDateFrom" >
                                <input type="text" readonly="readonly" value="<?php echo CommonUtils::getDateFormated($filters->currentDateFrom); ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            <input type="hidden" value="<?php echo CommonUtils::getDateFormated($filters->currentDateFrom, 'Y-m-d'); ?>" name="currentDateFrom" id="currentDateFrom" />
                         </div>
                         
                        <div class="formelm date-picker">
                             <label><?php echo JText::_('COM_ELGERGON_STEP_DATE_TO'); ?></label>
                            <div id="currentDateToHolder" class="input-append date" data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="currentDateTo">
                                
                                <input type="text"  readonly="readonly" value="<?php echo CommonUtils::getDateFormated($filters->currentDateTo); ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            <input size="16" type="hidden" value="<?php echo CommonUtils::getDateFormated($filters->currentDateTo, 'Y-m-d') ?>" name="currentDateTo" id="currentDateTo"/>
                        </div>
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idProjectStep') . ' ' . $this->forms['filters']->getInput('idProjectStep') ;?>
                        </div>
                    </div>
                    <div class="elg-column">
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('idCustomer');  ?>
                            <div id="idCustomerHolder"></div>
                        </div>
                        <div class="formelm">
                            <?php echo $this->forms['filters']->getLabel('telephone') . ' ' . $this->forms['filters']->getInput('telephone') ;?>
                        </div>
                        <div class="formelm" >
                            <label for="idCustomerMunicipality"><?php echo JText::_('COM_ELGERGON_CUSTOMER_CITY') ?></label>
                            <div id="idCustomerMunicipalityHolder"></div>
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
        getSearchData("index.php?option=com_elgergon&view=projects&format=json&controller=ajaxproxy&data[order]=id", msP, '<?php echo $filters->idProject ?>')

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
 });
    
    function getSearchData(url, target, initVal) {
            jQuery.getJSON(url, function(data){
               
                target.setData(data);
                target.setValue([initVal]);
            });
            target.clear(true);
        }
</script>
     * **/
      ?>
    <table class="list" >
        <?php
         if( in_array(12, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) 
                 || in_array(13, JFactory::getApplication()->getUserState("com_elgergon.user_groups"))
                 || in_array(14, JFactory::getApplication()->getUserState("com_elgergon.user_groups"))):
        
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
         
         endif;
        ?>    
        <thead>
            <tr>
                <td><?php echo JText::_('COM_ELG_ID') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_FULLNAME') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_COUNTY') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_CITY') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_COMMUNICATION') ?></td>
            </tr>
        </thead>
        <tbody>
            <?php 
                $data = $this->set1;
                foreach($data as $item): 
             ?>
            <tr>
                <td class="right" >
                    <a href="<?php echo JRoute::_($this->commonUrl . '&view=customer&id=' . $item->id)?>" ><?php echo CommonUtils::getNumWithZeros($item->id) ?></a>
                </td>
                <td>
                    <?php echo $item->fullname ?>
                </td>
                 <td>
                   <?php echo $item->county ?>
                </td>
                <td>
                   <?php echo $item->municipality ?>
                </td>
                <td>
                   <?php echo $item->telephone .'<br />' .  $item->mobile .'<br />' . $item->email ?>
                </td>
            </tr>
            <?php endforeach; ?>
    </table>
</div>
