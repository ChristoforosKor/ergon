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
     <h3><?php echo JText::_('COM_ELGERGON_FLOORELEVATION_INTERNALMEASURES') ?></h3>
     <div class="formelm">
        <div>

           <?php echo  $this->forms['measurements']->getLabel('measurementsHypsometriesOutside'), ' ', $this->forms['measurements']->getInput('eqmeasurementsHypsometriesOutside') , ' ', $this->forms['measurements']->getInput('measurementsHypsometriesOutside'); ?>
        </div>         
        <div>
           <?php echo  $this->forms['measurements']->getLabel('measurementsHypsometriesInside'), ' ', $this->forms['measurements']->getInput('eqmeasurementsHypsometriesInside'), ' ', $this->forms['measurements']->getInput('measurementsHypsometriesInside') ?>
        </div>
    </div>
    <div class="formelm">
        <div>
           <?php echo  $this->forms['measurements']->getLabel('measurementAreaOutside'), ' ',$this->forms['measurements']->getInput('eqmeasurementAreaOutside'), ' ' ,$this->forms['measurements']->getInput('measurementAreaOutside') ?>
        </div>
        <div>
           <?php echo  $this->forms['measurements']->getLabel('measurementAreaInside'), ' ',$this->forms['measurements']->getInput('eqmeasurementAreaInside'), ' ', $this->forms['measurements']->getInput('measurementAreaInside') ?>
        </div>                    
    </div>
    <div class="formelm">
        <div>
           <?php echo  $this->forms['measurements']->getLabel('measurementPerimetricOutside'), ' ',$this->forms['measurements']->getInput('eqmeasurementPerimetricOutside'), ' ', $this->forms['measurements']->getInput('measurementPerimetricOutside'); ?>
        </div>
        <div>
           <?php echo  $this->forms['measurements']->getLabel('measurementPerimetricInside'),' ', $this->forms['measurements']->getInput('eqmeasurementPerimetricInside'), ' ', $this->forms['measurements']->getInput('measurementPerimetricInside') ?>
        </div>                    
    </div>
    <?php 
          
        $htmlIndex = 0;
        require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php';
    ?>
 </form>
</div>
<script type="text/javascript" type="text/javacript" src="media/com_elgergon/js/calculate.js" ></script>                       