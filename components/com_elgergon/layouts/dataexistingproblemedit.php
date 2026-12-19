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
    
    <form method="post" action="<?php echo $this->formsActions['dataexistingproblem'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['dataexistingproblem']->getInput('id');
            echo $this->forms['dataexistingproblem']->getInput('idProjectState');
            echo $this->forms['projectstate']->getInput('idProjectStepState');
            
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <div class="elg-sections c3">
                <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
                  
                    <div class="formelm">
                        <?php echo $this->forms['dataexistingproblem']->getLabel('idExistingProblemAction') . $this->forms['dataexistingproblem']->getInput('idExistingProblemAction') ?>
                     </div>
                <div id="dataFooterEdit" >
                     <div class="formelm c3" >
                         <?php echo $this->forms['datafooter']->getLabel('stateComments') . $this->forms['datafooter']->getInput('stateComments') ?>
                     </div>
                </div>
				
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
