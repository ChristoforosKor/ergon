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
    
   
    <form method="post" action="<?php echo $this->formsActions['externalpartner'] ?>" id="adminForm">
       
        <?php  
       
            echo $this->forms['externalpartner']->getInput('id');
            echo $this->forms['externalpartner']->getInput('idPartnerType');
            
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            
             <div class="elg-sections" >
                 
                     
                     
                    
                                             
                           <div class="paymentform" id="advanceContainer" >
                                <div class="formelm" >
                                    <?php echo $this->forms['externalpartner']->getLabel('externalPartner') . $this->forms['externalpartner']->getInput('externalPartner') ?>
                                </div>
                                <div class="formelm" >
                                    <?php echo $this->forms['externalpartner']->getLabel('payday') . $this->forms['externalpartner']->getInput('payday') ?>
                                </div>
                                <div class="formelm" >
                                    <?php echo $this->forms['externalpartner']->getLabel('overdue') . $this->forms['externalpartner']->getInput('overdue') ?>
                                 </div>
                                 <div class="formelm" >
                                    <?php echo $this->forms['externalpartner']->getLabel('insurance') . $this->forms['externalpartner']->getInput('insurance') ?>
                                 </div>
                                 <div class="formelm" >
                                    <?php echo $this->forms['externalpartner']->getLabel('telephone') . $this->forms['externalpartner']->getInput('telephone') ?>
                                 </div>
                                <div class="formelm" >
                                    <?php echo $this->forms['externalpartner']->getLabel('email') . $this->forms['externalpartner']->getInput('email') ?>
                                </div>
                             </div>
                        
                      
                          
                 
               
            </div>
            <div class="clearfix">&nbsp;</div>
                <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?> 
            <div class="clearfix">&nbsp</div>
                <a href="index.php?option=com_elgergon&view=externalpartnersadmindelete&controller=controllerdelete&model=externalpartnersadminitem&delPrev=externalpartnersadmindeleteitem&id=<?php echo $this->forms['externalpartner']->getValue('id') ?>" class="btn btn-danger pull-right"><?php echo JText::_('COM_ELG_DELETE'); ?></a>
           
        </div>
             
    </form>
   
             
          
</div>
