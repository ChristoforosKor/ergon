<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Data thermal doma edit mesurements.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
?>
<div class="elg" >
 <?php require 'partprojecthead.php' ?>
 <form method="post" action="<?php echo $this->formsActions["measurements"]; ?>" > 
 <?php      
     echo $this->forms['measurements']->getInput('id');
     echo $this->forms['measurements']->getInput('idProjectState');
        echo JHtml::_('form.token');
    ?>
    <h3><?php echo JText::_('COM_ELGERGON_MEASURES') ?></h3>
    <div class="formelm cols">
        <div>
            <?php echo  $this->forms['measurements']->getLabel('hypsometries') , ' ' ,  $this->forms['measurements']->getInput('eqhypsometries'), ' ',  $this->forms['measurements']->getInput('hypsometries') ?>

        </div>
    </div>
    <div class="formlem cols" >
        <div>
            <?php echo  $this->forms['measurements']->getLabel('area'),  ' ',  $this->forms['measurements']->getInput('eqarea'), ' ',   $this->forms['measurements']->getInput('area') ?>

        </div>
    </div>
    <div  class="formelm cols" >
        <div>
            <?php echo $this->forms['measurements']->getLabel('perimeter') , ' ' ,  $this->forms['measurements']->getInput('eqperimeter'), ' ', $this->forms['measurements']->getInput('perimeter') ?>

        </div>
    </div>
    <?php 
        $htmlIndex = 0;
        require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php';
    ?>
 </form>
</div>
<script type="text/javascript" type="text/javacript" src="media/com_elgergon/js/calculate.js" ></script>                       