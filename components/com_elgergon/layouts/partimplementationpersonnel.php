<?php
/*------------------------------------------------------------------------
# com_elgalocrm - e-logism's project managment
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
defined('_JEXEC') or die('Restricted access');



 JText::script('COM_ELG_ID');
 JText::script('COM_ELGERGON_ENERGYINSPECTOR_SHORT');
 JText::script('COM_ELGERGON_ADDRESS');
 JText::script('COM_ELGERGON_COMMUNICATION');
?>
<fieldset>
       







        </div>

        <div class="formelm">
			<label><?php echo JText::_('COM_ELGERGON_DATE') ?></label>
            <div class="input-append date" id="stateDate"  data-date-format="dd/mm/yyyy  hh:ii">
                <input class="span2" size="16" type="text" name="stateDate" value="<?php echo date('d/m/Y H:i') ?>" readonly="readonly" >
                <span class="add-on"><i class="icon-calendar"></i></span>
            </div>
        </div>
        <div class="formelm c3">
           <?php echo $this->forms['projectstate']->getLabel('stateComments') . $this->forms['projectstate']->getInput('stateComments') ?>
        </div>

	</fieldset>
<div class="clearfix">&nbsp;</div>
<script type="text/javascript" src="media/com_elgergon/js/magicsuggest-1.3.1.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>

<script type="text/javascript" >
    var md = null;
    function getEPData(url, target) {
        getEPData(url, target, null);
    }
    function getEPData(url, target, initVal) {
            jQuery.getJSON(url, function(data){
                target.setData(data);
                target.setValue(initVal+'');
            });
            target.clear(true);
    }

    function getEIData() {
         jQuery.getJSON("index.php?option=com_elgergon&model=energyinspectors&format=json&controller=jsonproxy&data[idCounty]=" + jQuery('#idProjectCounty').val(),
            function(data){
                if(data.data.length > 0)jQuery('#noInspectorsFound').show(); else jQuery('#noInspectorsFound').hide();
                Tempo.prepare('ei-template').render(data.data);
                md = jQuery('#modal').modal({show: true});
         });

    }


    jQuery(document).ready(function(){

                showEI();

                var msBC = jQuery('#idBankContactHolder').magicSuggest({
                    id: 'idBankContact',
                    name: 'idBankContact',
                    expandOnFocus: true,
                    required: false,
                    valueField: 'id',
                    maxSelection: 1,
                    selectionPosition: 'inner',

                    blur: function(item){
                        item.collapse();
                    }
                });
                getEPData("index.php?option=com_elgergon&view=externalpartners&format=json&controller=ajaxproxy&data[idPartnerType]=1", msBC, idBankContactInit);


                var msPM = jQuery('#idProjectMechanicHolder').magicSuggest({
                    id: 'idProjectMechanic',
                    name: 'idProjectMechanic',
                    expandOnFocus: true,
                    required: false,
                    valueField: 'id',
                    maxSelection: 1,
                    selectionPosition: 'inner',

                    blur: function(item){
                        item.collapse();
                    }
                });
                getEPData("index.php?option=com_elgergon&view=externalpartners&format=json&controller=ajaxproxy&data[idPartnerType]=2", msPM, idProjectMechanicInit);


                var msPB = jQuery('#idProjectBuilderHolder').magicSuggest({
                    id: 'idProjectBuilder',
                    name: 'idProjectBuilder',
                    expandOnFocus: true,
                    required: false,
                    valueField: 'id',
                    maxSelection: 1,
                    selectionPosition: 'inner',

                    blur: function(item){
                        item.collapse();
                    }
                });
                getEPData("index.php?option=com_elgergon&view=externalpartners&format=json&controller=ajaxproxy&data[idPartnerType]=3", msPB, idProjectBuilderInit);

                var msPR = jQuery('#idProjectTileRoofManHolder').magicSuggest({
                    id: 'idProjectTileRoofMan',
                    name: 'idProjectTileRoofMan',
                    expandOnFocus: true,
                    required: false,
                    valueField: 'id',
                    maxSelection: 1,
                    selectionPosition: 'inner',

                    blur: function(item){
                        item.collapse();
                    }
                });
                getEPData("index.php?option=com_elgergon&view=externalpartners&format=json&controller=ajaxproxy&data[idPartnerType]=4", msPR, idProjectTileRoofManInit);

                var msPP = jQuery('#idProjectPlateManHolder').magicSuggest({
                    id: 'idProjectPlateMan',
                    name: 'idProjectPlateMan',
                    expandOnFocus: true,
                    required: false,
                    valueField: 'id',
                    maxSelection: 1,
                    selectionPosition: 'inner',

                    blur: function(item){
                        item.collapse();
                    }
                });
                getEPData("index.php?option=com_elgergon&view=externalpartners&format=json&controller=ajaxproxy&data[idPartnerType]=5", msPP, idProjectPlateManInit);

                var msp =jQuery('#idMunicipalityProjectHolder').magicSuggest({
                    id: 'idMunicipalityProject',
                    name: 'idMunicipalityProject',
                    data: mndp,
                    expandOnFocus: true,
                    required: true,
                    valueField: 'id',
                    maxSelection: 1,
                    selectionPosition: 'inner',
                    blur: function(item){
                        item.collapse();
                    }

                });



                jQuery('#idProjectCounty').change(function(data){
                    var val = data.target.value;
                    if(val == lCP) return;
                    lCP = val;
                    msp.clear(true);
                    if(!(val in municipalities)) {
                        mndp ={};
                    }
                    else {
                        mndp = municipalities[lCP];
                    }
                    msp.setData(mndp);

                });

                var sD= jQuery('#stateDate').datetimepicker(
                {
                   todayHighlight: true,
                   language: 'el',
                   minuteStep: 30


                });
                if(idMunInitP != null) {
                    msp.setValue([idMunInitP.toString()]);

                }
            });
            var jmodal;
            function setEnergyInspector()
            {

                var f = jQuery('input[name=eiSelected]:checked');
                if(f.length > 0) {
                    var value = f.val(); //parent('td').siblings('.inspector-id').text();
                    var text = f.parent('td').siblings('.inspector-name').text();
                    jQuery('#eiLink').text(text);
                    jQuery('#idEnergyInspector').val(value);
                }
            }

            function showEI() {
                jmodal = jQuery('#ajax-modal');
                jQuery('#eiLink').on('click', function(){
                     setTimeout(function(){
                        jmodal.load('index.php?option=com_elgergon&view=energyinspectors&format=ajax&controller=ajaxproxy&data[idCounty]=' + jQuery('#idProjectCounty').val(), '', function(){
                            jmodal.modal({backdrop: false, show: true});

                        });
                    }, 1000);
                });
            }


        </script>

<?php
    $htmlIndex = 0;
    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
?>

   <div id="modal" class="modal hide">
    <div class="modal-header">
        <h2><?php echo JText::_('COM_ELGERGON_SELECT_ENERGY_INSPECTOR') ?></h2>
    </div>
    <div class="modal-body">

    </div>
    <div class="modal-footer">
         <a href="#" class="btn" id="closewin02">Cancel</a>
         <a href="#" class="btn btn-primary" id="okwin02">Save Changes</a>
    </div>

</div>
 <div id="ajax-modal" class="modal hide fade" tabindex="-1"></div>