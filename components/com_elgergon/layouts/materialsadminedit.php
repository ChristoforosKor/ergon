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
    
   
    <form method="post" action="<?php echo $this->formsActions['materials'] ?>" id="adminForm">
       
        <?php  
       
            echo $this->forms['materials']->getInput('id');
            echo $this->forms['materials']->getInput('language');
            
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            
             <div class="elg-sections" >
                 
                     
                     
                    
                                             
                           <div class="paymentform" id="advanceContainer" >
                                <div class="formelm" >
                                    <?php echo $this->forms['materials']->getLabel('code') . $this->forms['materials']->getInput('code') ?>
                                </div>
                                <div class="formelm" >
                                    <?php echo $this->forms['materials']->getLabel('idProjectType') . $this->forms['materials']->getInput('idProjectType') ?>
                                </div>
                                <div class="formelm" >
                                    <?php echo $this->forms['materials']->getLabel('material') . $this->forms['materials']->getInput('material') ?>
                                </div>
                                <div class="formelm" >
                                    <?php echo $this->forms['materials']->getLabel('idUnit') . $this->forms['materials']->getInput('idUnit') ?>
                                 </div>
                                 <div class="formelm" >
                                    <?php echo $this->forms['materials']->getLabel('unitprice') . $this->forms['materials']->getInput('unitprice') ?>
                                 </div>
                                <div class="formelm" >
                                    <?php echo $this->forms['materials']->getLabel('idUnitBuy') . $this->forms['materials']->getInput('idUnitBuy') ?>
                                </div>
                                <div class="formelm" >
                                    <?php echo $this->forms['materials']->getLabel('unitPriceBuy') . $this->forms['materials']->getInput('unitPriceBuy') ?>
                                </div>
                                 
                             </div>
                        
                       
                        <div class="formelm c3">
                            <?php 
                               echo $this->forms['materials']->getLabel('comments') . $this->forms['materials']->getInput('comments') 
                            ?>
                        </div>
                      
                          
                 
               
            </div>
            <div class="clearfix">&nbsp;</div>
                <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?> 
            <div class="clearfix">&nbsp;</div>
            <a href="index.php?option=com_elgergon&view=materialsadmindelete&controller=controllerdelete&model=materialsadminitem&delPrev=materialsadmindeleteitem&id=<?php echo $this->forms['materials']->getValue('id') ?>" class="btn btn-danger pull-right"><?php echo JText::_('COM_ELG_DELETE'); ?></a>
           
        </div>
             
    </form>
   
             
          
</div>
