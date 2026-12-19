<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Customer layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
 $data = $this->data->afterSales;
?>


<div class="elg">
	<div class="form">
		<h3>After sales Μόνωσης υπογείου</h3>
                <?php if($data != null) : 
                     include JPATH_COMPONENT_SITE .'/layouts/aftersalesintro.php';
                    ?>
		<table class="table">
			<tr>
				<td>Πραγματοποιήθηκε υδροβολή της επιφάνειας;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isJettingOk); ?></strong></td>
			</tr>
			<tr>
				<td>Απομακρύνθηκαν τυχόν φουρκέτες κλπ</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isHairPinsRemoved); ?></strong></td>
			</tr>
			<tr>
				<td>Υπάρχει αντιδιαβρωτική προστασία των οπλισμών;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isAntiCorrosionExists); ?></strong></td>
			</tr>
			<tr>
				<td>Αναφέρετε μέθοδο που ακολουθήθηκε στους πλευρικούς αρμούς του κτιρίου.</td>
				<td><strong><?php echo $data->sideMethod; ?></strong></td>
			</tr>
			<tr>
				<td>Αρμοδιακοπή πραγματοποιήθηκε μεταξύ αρμού και στοιχείου;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isArmodiakopiComleted); ?></strong></td>
			</tr>
			<tr>
				<td>Η αποστραγγιστική μεμβράνη τοποθετήθηκε:</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isDrainageCompleted); ?></strong></td>
			</tr>
			<tr>
				<td>Η στήριξη πραγματοποιήθηκε βάση προδιαγραφών / στήριξη με βύσματα</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isSupportStandrd); ?></strong></td>
			</tr>
			<tr>
				<td>Αναφέρετε τρόπο στήριξης της μεμβράνης στα σημεία επαφής με το έδαφος:</td>
				<td><strong><?php echo $data->supportType; ?></strong></td>
			</tr>
			<tr>
				<td>Πραγματοποιήθηεκ οπτική απεικόνιση του έργου για κάθε φάση;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isOpticalVisualOk); ?></strong></td>
			</tr>
			<tr>
				<td>Ταμπέλα τοποθετήθηκε;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isSignPlacedOk); ?></strong></td>
			</tr>
			<tr>
				<td>Τα απορρίματα εναποτέθηκαν σε:</td>
				<td><strong><?php echo $data->garbagePlace; ?></strong></td>
			</tr>
                         <tr>
                            <td style="width:45%;min-height:5em">O παραδίδων</td>
                            <td style="width:45%;min-height:5em" >Ο παραλαβών<td>
                        </tr>
		</table>

		<div class="clear-fix">&nbsp;</div>

		<hr>

		 <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?> 
                <?php endif ; ?>
	</div>
</div>
