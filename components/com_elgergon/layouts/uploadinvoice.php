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
     <?php //require 'partprojecthead.php' ?>
   
    <form method="post" action="<?php echo $this->formsActions['invoice'] ?>" id="adminForm"   enctype="multipart/form-data">
        <?php  
       
            echo $this -> forms['invoice'] -> getInput('id');
            echo $this -> forms['invoice'] -> getInput('connection_id');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <fieldset>
                <legend><?php echo JText::_('COM_ELG_ERGON_INVOICE') ?></legend>
                <div class="formelm">
                    <?php echo $this -> forms['invoice'] -> getLabel('invoice_type_id') . $this -> forms['invoice'] -> getInput('invoice_type_id'); ?> 
                </div>
                <div class="formelm" >
                    <?php echo $this -> forms['invoice'] -> getLabel('invoice_file') . $this -> forms['invoice'] -> getInput('invoice_file'); ?> 
                </div>            
            </fieldset>
        </div>
        <div class="clear-fix">&nbsp;</div>
        <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
        ?>
    </form>
</div>