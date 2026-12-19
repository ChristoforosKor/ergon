<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Data gutter layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
 $inp = JFactory::getApplication() -> input;
?>
<div class="elg">
     <?php 
     require 'partstechscripts.php' ;
    require 'partprojecthead.php';
    require 'partprojectappointmenthead.php' ;
    ?>
   
 
     <h3><?php echo JText::_('COM_ELG_DATA'); ?></h3>
    <?php
    if ( count($this -> set1) > 0 ): ?>
     <div class="row">
         <div class="span12">
            <span class="label label-info">Υφιστάμενος Πάροχος</span><br />  
            <strong><?php echo $this -> set1 [0] [ 'provider' ]; ?></strong>
         </div>
     </div>
       <div class="row" >
            <div class="span12">
                <span class="label label-info">Τάση</span><br /> 
                <strong><?php echo $this -> set1 [0] [ 'voltage' ]; ?></strong>
            </div>
       </div>
       <div class="row" >
            <div class="span12" ><span class="label label-info">Είδος Τιμολογίου</span><br /> 
            <strong><?php echo $this -> set1 [0] [ 'contract_category' ]; ?></strong></div>
       </div>
       <div class="row" >
           <div class="span12"><span class="label label-info" >Τιμή Υφιστάμενου Παρόχου Kwh</span><br /> 
            <strong><?php echo $this -> set1 [0] [ 'kwh_cost' ]; ?></strong></div>
       </div>
       <div class="row" >
            <div class="span12" ><span class="label label-info">Τιμή Υφιστάμενου Παρόχου Ισχύος</span><br /> 
            <strong><?php echo $this -> set1 [0] [ 'power_cost' ]; ?></strong></div>
       </div>
       <div class="row" >
            <div class="span12" ><span class="label label-info">Εγγύηση</span><br /> 
            <strong><?php echo $this -> set1 [0] [ 'guarantee' ]; ?></strong></div>
       </div>
        <div class="row" >
            <div class="span12" ><span class="label label-info">Υπάρχει προηγούμενο ανεξόφλητο</span><br /> 
            <strong><?php echo CommonUtils::getYesNo( $this -> set1 [0] [ 'has_rest' ] ); ?></strong></div>
       </div>
        <div class="row" >
            <div class="span12" ><span class="label label-info">Έχει ρύθμιση</span><br /> 
            <strong><?php echo CommonUtils::getYesNo( $this -> set1 [0] [ 'has_settlement' ] ); ?></strong></div>
       </div>
     </table>
    <?php endif; ?>
    
    <div class="clearfix"></div>
<?php 
    if($inp -> getInt('s', 0) != 1):
    require JPATH_COMPONENT_SITE . '/layouts/datapartfooterview.php';   
    $htmlIndex = 0; ?>
    <div class="clearfix"></div>
<?php 
    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php';
endif;?>     
</div>
