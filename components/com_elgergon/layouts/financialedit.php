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
     <?php require 'partprojecthead.php' ?>
   
    <form method="post" action="<?php echo $this->formsActions['projectstate'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['projectstate']->getInput('id');
           
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            
             <div class="elg-sections " >
                 <fieldset>
                   
                     <div class="cols" >
                        <div class="formelm" >
                            <?php 
                                echo $this->forms['projectstate']->getLabel('idFinancialProgramState')  . $this->forms['projectstate']->getInput('idFinancialProgramState') ; 
                            ?>
                            
                        </div>                 
                   </div>
                </fieldset>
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
