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
   
    <form method="post" action="<?php echo $this->formsActions['protocol'] ?>" id="adminForm"   enctype="multipart/form-data">
        <?php  
       
            echo $this->forms['protocol']->getInput('id');
            echo $this->forms['protocol']->getInput('idProjectState');
            echo $this->forms['protocol']->getInput('idProject');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <fieldset>
               <legend><?php echo JText::_('COM_ELGERGON_DATA_PROPOSAL') ?></legend>
               <div class="elg-column elg-sections c3" >
                    <div class="formelm"  style="display:none">
                       <?php echo $this->forms['protocol']->getLabel('protocolTitle') . $this->forms['protocol']->getInput('protocolTitle') ?> 
                    </div>
                    <div class="formelm" >
                       <?php echo $this->forms['protocol']->getLabel('protocolFile') . $this->forms['protocol']->getInput('protocolFile') ?> 
                    </div>
                    <div class="formelm c3" >
                       <?php echo $this->forms['protocol']->getLabel('comments') . $this->forms['protocol']->getInput('comments') ?>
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