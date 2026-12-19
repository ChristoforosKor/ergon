<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Dry asphaltic edit mesurements.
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
   
     echo $this->forms['measurements']->getInput('idProjectState');
        echo JHtml::_('form.token');
    ?>
    <h3><?php echo JText::_('COM_ELGERGON_MEASURES') ?></h3>
    <div class="formelm cols">
        <div>
           <?php echo  $this->forms['measurements']->getLabel('measuremetnshypsometries') , ' ', $this->forms['measurements']->getInput('eqmeasuremetnshypsometries'), ' ',  $this->forms['measurements']->getInput('measuremetnshypsometries'); ?>
        </div>
    </div>
    <div class="formelm cols">
        <div>
           <?php echo  $this->forms['measurements']->getLabel('measurementsarea'), ' ', $this->forms['measurements']->getInput('eqmeasurementsarea'), ' ', $this->forms['measurements']->getInput('measurementsarea') ?>
        </div>
    </div>
    <div class="formelm cols">
        <div>
           <?php echo  $this->forms['measurements']->getLabel('measurementsPerimeter'), ' ', $this->forms['measurements']->getInput('eqmeasurementsPerimeter'), ' ', $this->forms['measurements']->getInput('measurementsPerimeter'); ?>
        </div>
    </div>
    <?php 
        $htmlIndex = 0;
        require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php';
    ?>
 </form>
</div>
<script type="text/javascript" type="text/javacript" src="media/com_elgergon/js/calculate.js" ></script>                       