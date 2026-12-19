<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 
 /**
  * Data dry asphaltic edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
?>

<div class="elg">
    
   
    <form method="post" action="<?php echo $this->formsActions['partner'] ?>" id="adminForm">
       <?php  
            echo $this->forms['partner']->getInput('id');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <div class="elg-sections" >
                 <fieldset>
                     <legend><?php echo JText::_('COM_ELGERGON_PARTNER'); ?></legend>
                     <div class=" formelm cols" >
                        <div class="paymentform">
                            <div class="formelm">
                                <?php echo $this->forms['partner']->getLabel('externalPartner') . $this->forms['partner']->getInput('externalPartner')  ?>
                            </div>
                            <div class="formelm">
                                <?php echo $this->forms['partner']->getLabel('idPartnerType') . $this->forms['partner']->getInput('idPartnerType')  ?>
                            </div>
                            <div class="formelm">
                                <?php echo $this->forms['partner']->getLabel('telephone') . $this->forms['partner']->getInput('telephone')  ?>
                            </div>
                            <div class="formelm">
                                <?php echo $this->forms['partner']->getLabel('email') . $this->forms['partner']->getInput('email')  ?>
                            </div>
                        </div>
                </fieldset>
            </div>
            <div class="clearfix">&nbsp;</div>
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