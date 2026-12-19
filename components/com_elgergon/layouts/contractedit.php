<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * contract edit form layout.
  * @package e-logism.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
 
 
 
?>

<div class="elg">
     <?php require 'partprojecthead.php' ?>
   
    <form method="post" action="<?php echo $this->formsActions['contract'] ?>" id="adminForm"   enctype="multipart/form-data">
        <?php  
       
            echo $this->forms['contract']->getInput('id');
            echo $this->forms['contract']->getInput('idProjectState');
            echo $this->forms['contract']->getInput('idProject');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <fieldset>
               <legend><?php echo JText::_('COM_ELGERGON_INSURRANCE_CONTRACT') ?></legend>
               <div class="elg-column elg-sections c3" >
                 
                   <?php if($this->basicData['idStep'] == 12 ) : ?>
                   <div class="formelm" >
                       <?php echo $this->forms['contract']->getLabel('contractFile') . $this->forms['contract']->getInput('contractFile') ?> 
                   </div>
                   <?php endif; ?>
                   <div class="formelm" >
                       <?php echo $this->forms['contract']->getLabel('warrantyFile') . $this->forms['contract']->getInput('warrantyFile') ?> 
                   </div>
                   <div class="formelm c3" >
                       <?php echo $this->forms['contract']->getLabel('stateComments') . $this->forms['contract']->getInput('stateComments') ?>
                   </div>
               </div>
            </fieldset>
              
                
               
            </div>
            <div class="clear-fix">&nbsp;</div>
                <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?> 
             
           
        
             
    </form>
     <div class="right" >
        <?php // require JPATH_COMPONENT_SITE . '/common/html/deleteitembutton.php'?>
    </div>
             
          
</div>