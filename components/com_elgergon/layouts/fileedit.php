<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Proposal edit form layout.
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
       
            echo $this->forms['proposal']->getInput('id');
            echo $this->forms['proposal']->getInput('idProjectState');
            echo $this->forms['proposal']->getInput('idProject');
            echo $this->forms['proposal']->getInput('idProposalType');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <fieldset>
               <legend><?php echo JText::_('COM_ELGERGON_DATA_PROPOSAL') ?></legend>
               <div class="elg-column elg-sections c3" >
                 
                   <div class="formelm"  style="display:none">
                       <?php echo $this->forms['proposal']->getLabel('proposalTitle') . $this->forms['proposal']->getInput('proposalTitle') ?> 
                   </div>
                   <div class="formelm" >
                       <?php echo $this->forms['proposal']->getLabel('proposalFile') . $this->forms['proposal']->getInput('proposalFile') ?> 
                   </div>
                   <?php /**
                   <div class="formelm" >
                       < ? php echo $this->forms['proposal']->getLabel('idProposalRank') . $this->forms['proposal']->getInput('idProposalRank') ?> 
                   </div>
                    * 
                    */?>
                   <div class="formelm c3" >
                       <?php echo $this->forms['proposal']->getLabel('comments') . $this->forms['proposal']->getInput('comments') ?>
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