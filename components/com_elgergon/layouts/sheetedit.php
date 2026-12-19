<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Sheet edit form layout.
  * @package e-logism.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
?>

<div class="elg">
     <?php require 'partprojecthead.php' ?>
   
    <form method="post" action="<?php echo $this->formsActions['proposal'] ?>" id="adminForm"   enctype="multipart/form-data">
        <?php  
       
            echo $this->forms['sheet']->getInput('id');
            echo $this->forms['sheet']->getInput('idProjectState');
             echo $this->forms['sheet']->getInput('idProject');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <fieldset>
               <legend><?php echo JText::_('COM_ELGERGON_DATA_PROPOSAL_SHEET') ?></legend>
               <div class="elg-column elg-sections c3" >
                  
                   <div class="formelm" >
                       <?php echo $this->forms['sheet']->getLabel('sheet') . $this->forms['sheet']->getInput('sheet') ?> 
                   </div>
                   <div class="formelm c3" >
                       <?php echo $this->forms['sheet']->getLabel('comments') . $this->forms['sheet']->getInput('comments') ?>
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