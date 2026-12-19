<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Personnel payments filters.
  * @package e-logism.joomla.ergon;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
    $doc = JFactory::getDocument();
    $doc->addStyleSheet("media/com_elgergon/css/magicsuggest-1.3.1.css");
    $doc->addStyleSheet('media/com_elgergon/css/site.filters.css');
    $doc->addStyleSheet('media/com_elgergon/css/site.stylesheet.css');
    $doc->addStyleSheet('media/com_elgergon/css/site.stylesheettf.css');
    $doc->addStyleSheet("media/com_elgergon/css/bootstrap-datetimepicker.min.css");
    $this->forms['salaryfilters']->setFieldAttribute('paymentDateFrom', 'label', Jtext::_('COM_ELGERGON_DATE_LABOR_FROM'));
    $this->forms['salaryfilters']->setFieldAttribute('paymentDateTo', 'label', Jtext::_('COM_ELGERGON_DATE_LABOR_TO'));
 ?>



    
    
     
     <div class="form no-print filters" >
        <form action="<?php echo $this->commonUrl . '&view=' . $this->basicData['view'] ?>" method="post">
              <?php
                echo $this->forms['salaryfilters']->getInput('isSubmited');
                echo JHtml::_('form.token');  
                ?>
            <fieldset class="c3 three-columns">
                <legend><?php echo JText::_('COM_ELGERGON_SEARCH_FILTERS') ?></legend>
                    <div class="elg-column">
                        
                        <div class="formelm date-picker">
                            <?php echo $this->forms['salaryfilters']->getLabel('paymentDateFrom'); ?>
                            <div class="input-append date" id="paymentDateFromHolder"    data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="paymentDateFrom" >
                                <input type="text" readonly="readonly" value="<?php echo CommonUtils::getDateFormated($this->forms['salaryfilters']->getValue('paymentDateFrom', '')); ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            <input type="hidden" value="<?php echo CommonUtils::getDateFormated($this->forms['salaryfilters']->getValue('paymentDateFrom',''), 'Y-m-d'); ?>" name="paymentDateFrom" id="paymentDateFrom" />
                         </div>
                    
                        <div class="formelm date-picker">
                            <?php echo $this->forms['salaryfilters']->getLabel('paymentDateTo'); ?>
                            <div id="paymentDateToHolder" class="input-append date" data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="paymentDateTo">
                                <input type="text"  readonly="readonly" value="<?php echo CommonUtils::getDateFormated($this->forms['salaryfilters']->getValue('paymentDateTo', '')); ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            <input size="16" type="hidden" value="<?php echo CommonUtils::getDateFormated($this->forms['salaryfilters']->getValue('paymentDateTo'), 'Y-m-d') ?>" name="paymentDateTo" id="paymentDateTo"/>
                        </div>
                    </div>
                    <div class="elg-column">
                        <!-- div class="formelm">
                            < ? php echo $this->forms['salaryfilters']->getLabel('idProject') . $this->forms['salaryfilters']->getInput('idProject'); ?>
                        </div -->
                        <div class="formelm">
                            <?php echo $this->forms['salaryfilters']->getLabel('idProject') ; ?>
                            <?php /**. ' ' . $this->forms['filters']->getInput('idProject') **/ ;?>
                            <div id="idProjectHolder"></div>
                        </div>
                        <div class="formelm">
                            <?php echo $this->forms['salaryfilters']->getLabel('idPersonnel') . ' ' . $this->forms['salaryfilters']->getInput('idPersonnel') ;?>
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
            
            
            function getSearchData(url, target, initVal) {
                jQuery.getJSON(url, function(data){
                    target.setData(data);
                    target.setValue([initVal]);
                });
                target.clear(true);
            }
            
            jQuery('.date-picker .date').datetimepicker(
            {
               todayHighlight: true,
               language: 'el',
               startView: 2,
               minView: 2,
               autoclose: true,
               forceParse: 0
            });
            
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
            
             getSearchData("index.php?option=com_elgergon&view=projects&format=json&controller=ajaxproxy&data[order]=id", msP, '<?php echo  $this->forms['salaryfilters']->getValue('idProject'); ?>');
    });
    </script>
