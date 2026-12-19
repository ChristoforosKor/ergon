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
    <div class="row">
        <h3><?php echo JText::_('COM_ELGERGON_PHOTOS'); ?></h3>
        <div class="col-md-12">
                     <?php
                            $idPhotoType = 118;
                            require JPATH_COMPONENT_SITE . '/layouts/partphotos.php'; 
                    ?>
        </div>
    </div>
    <hr />
     <h3><?php echo JText::_('COM_ELG_DATA'); ?></h3>
    <?php
    if ( count($this -> set1) > 0 ): ?>
     <table>
        <tr>
            <th>Κόστος Kwh</th>
            <td><?php echo $this -> set1 [0] [ 'wattCost' ]; ?></td>
        </tr>
        <tr>
            <th>Πάροχος Ηλεκτρικού Ρεύματος</th>
            <td><?php echo $this -> set1 [0] [ 'powerCompany' ]; ?></td>
        </tr>
        <tr>
            <th>Τιμολόγιο Ηλεκτρικού Ρεύματος</th>
            <td><?php echo $this -> set1 [0] [ 'powerType' ]; ?></td>
        </tr>
        <tr>
            <th>Τύπος καταστήματος</th>
            <td><?php echo $this -> set1 [0] [ 'merchantType' ]; ?></td>
        </tr>
     </table>
    <?php endif;
    foreach($this -> secs as $sIt): ?>
        <div class="row">
         
            <div class="col-md-12">
                <table class="table table-bordered table-condensed table-striped" > 
                    <caption>Όροφος/ Τμήμα: <?php echo $sIt['sec']; ?></caption>
                    <thead>
                        <tr>
                            <th colspan="2">Λάμπες</th><th colspan="2">Ισχύς</th><th rowspan="2">Ώρες / Ημέρα</th><th rowspan="2">Ημέρ. / Έτος</th><th rowspan="2">Ποσότητα</th></tr><tr><th>Παλιά</th><th>Νέα</th><th>Παλιά</th><th>Νέα</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($sIt['data'] as $lamp): ?>
                        <tr><td><?php echo $lamp['oldLamp']; ?></td><td><?php echo $lamp['code']; ?></td><td><?php echo $lamp['oldWatt']; ?></td><td><?php echo $lamp['newWatt']; ?></td><td><?php echo $lamp['hourperday']; ?></td><td><?php echo $lamp['dayperyear']; ?></td><td><?php echo $lamp['quantity']; ?></td></tr>
                    <?php     
                        endforeach;
                        unset($lamp);
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
<?php  
    endforeach;
    unset($sIt); ?>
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
