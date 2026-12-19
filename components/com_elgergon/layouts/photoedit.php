<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Photo layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<div class="elg">
   <?php require 'partprojecthead.php' ?>
    
       <form  method="post" enctype="multipart/form-data" action="<?php echo $this->formsActions['photo'] ?>" id="adminForm" >   
            <?php  
             echo $this->forms['photo']->getInput('id');
             echo $this->forms['photo']->getInput('idProjectState');
             echo JHtml::_('form.token'); 
            ?>
           <div class="form">
                <div class="elg-column 3">
                    <?php
                        if($this->basicData['id'] > 0) :
                    ?>
                            <div class="formelm">
                                <img src="images/elgergon/<?php echo $this->forms['photo']->getValue('id') . '_med.' . $this->forms['photo']->getValue('photoExt') ?>" /> 
                            </div>
                    <?php
                        endif;
                    ?>
                    <div class="formelm" >
                        <?php echo $this->forms['photo']->getLabel('photoLegend') . $this->forms['photo']->getInput('photoLegend'); ?>
                    </div>
                    <div class="formelm c2" >
                        <?php echo $this->forms['photo']->getLabel('photoComments') . $this->forms['photo']->getInput('photoComments'); ?>
                    </div>
                     <div class="formelm" >
                        <?php echo $this->forms['photo']->getLabel('uploadFile') . $this->forms['photo']->getInput('uploadFile'); ?>
                    </div>
                    <div class="clear-fix">&nbsp;</div>
                    <?php
                        $htmlIndex = 0;
                        require JPATH_COMPONENT_SITE .'/libraries/joomla/html/actionbuttons.php' 
                    ?>
                </div>
             </div>
       </form>
    <div class="clear-fix">&nbsp;</div>
    <div class="right">
       <?php require JPATH_COMPONENT_SITE . '/libraries/joomla/html/deleteitembutton.php' ?>
    </div>
</div>

