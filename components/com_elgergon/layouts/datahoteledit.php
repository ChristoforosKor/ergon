<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Customer edit form layout.
  * @package e-logism.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
?>

<div class="elg">
    
    <form method="post" action="<?php echo $this->formsActions['datahotel'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['datahotel']->getInput('id');
            echo $this->forms['datahotel']->getInput('idProjectState');
            echo $this->forms['datahotel']->getInput('idNextStep');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
                 <div class="col-md-12">
                        <?php
                            echo $this->forms['projectstate']->getLabel('idProjectStepState'),  $this->forms['projectstate']->getInput('idProjectStepState');
                        ?>
                </div>
                <div class="col-md-12">
                        <?php echo $this -> forms['datahotel'] -> getLabel('idProjectAssociation'), ' ', $this -> forms['datahotel'] -> getInput('idProjectAssociation'); ?>
                </div>
                <div id="dataFooterEdit">
                       <?php echo $this->forms['datafooter']->getLabel('stateComments') . nl2br( $this->forms['datafooter']->getInput('stateComments') ); ?>
                </div>
            <div class="clear-fix">&nbsp;</div>
                <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?>  
            </div>
           
    </form>
     <div class="right" >
        <?php // require JPATH_COMPONENT_SITE . '/common/html/deleteitembutton.php'?>
    </div>
</div>

<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>   
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>   

<script type="text/javascript">
        var father = null;
        
        
                
        jQuery(document).ready(function(){
            
            //canvasPainginitialize('customerSignature');
            
            father = jQuery(jQuery('div.elg div.form div.elg-sections')[0]);
            father.find("input[type='radio']").click(function(event){
                                toggleItem(event.target);
                        
            });
            
            father.find("select").change(function(event){
               toggleItem(event.target);
            });
            
            father.find("input[type='radio']:checked").each(function(index, elm){
                toggleItem(elm);
            });
            father.find("select").each(function(index, elm){
                toggleItem(elm);
            });
        });
               
        
        function toggleItem(itm){
           
          
        }     
   </script>