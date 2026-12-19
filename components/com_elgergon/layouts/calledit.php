<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Call edit form layout.
  * @package e-logism.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
?>

<div class="elg">
     <?php require 'partprojecthead.php' ?>
   
    <form method="post" action="<?php echo $this->formsActions['call'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['call']->getInput('id');
              echo $this->forms['call']->getInput('idProjectState');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            
           
                 <fieldset>
                     <legend><?php echo JText::_('COM_ELGERGON_DATA_CALL') ?></legend>
                   <div class="elg-column" >
                      
                        <div class="formelm" >
                            <?php echo $this->forms['call']->getLabel('callDate') . $this->forms['call']->getInput('callDate') ?> 
                        </div>
                        <div class="formelm" >
                            <?php echo $this->forms['call']->getLabel('callNumber') . $this->forms['call']->getInput('callNumber') ?> 
                        </div>
                   
                        <div class="formelm" >
                            <?php echo $this->forms['call']->getLabel('callDuration') . $this->forms['call']->getInput('callDuration') ?> 
                        </div>
                   
                        <div class="formelm c2" >
                            <?php echo $this->forms['call']->getLabel('comments') . $this->forms['call']->getInput('comments') ?>
                        </div>
                    </div>
                     
                 </fieldset>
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