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
		<h3>After sales Υπερύψωση δαπέδου</h3>
                 <?php if($data != null) : 
                      include JPATH_COMPONENT_SITE .'/layouts/aftersalesintro.php';
                     ?>
		<table class="table">
			<tr>
				<td>Ημερομηνία και ώρα παραγωγής προϊόντος</td>
                                <td><strong><?php echo CommonUtils::getDateFormated($data->productionDate); ?></strong></td>
			</tr>
			<tr>
				<td>Carbobeton:</td>
				<td><strong><?php echo $data->idCarbobeton; ?></strong></td>
			</tr>
			<tr>
				<td>Τοποθέτηση περιμετρικής ταινίας:</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isPerimetricFilmOk); ?></strong></td>
			</tr>
			<tr>
				<td>Πραγματοποίηση αρμών διαστολής σε εσωτερικούς χώρους > 24m²</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isJointInternalOk); ?></strong>, <strong><?php $data->internalJointPlace; ?></strong></td>
			</tr>
			<tr>
				<td>Πραγματοποίηση αρμών διαστολής σε εξωτερικούς χώρους > 16m²</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isJointExternalOk); ?></strong></td>
			</tr>
			<tr>
				<td><span class="subelement">Αναφέρετε σε ποιούς χώρους:</span></td>
				<td><strong><?php echo CommonUtils::getYesNo($data->extrnalJointPlace); ?></strong></td>
			</tr>
			<tr>
				<td>Πραγματοποιήθηκε έλεγχος των υδρορροών για το αν είναι βουλωμένες;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isGutterCheckOk); ?></strong></td>
			</tr>
			<tr>
				<td>Ενημερώθηκε ο πελάτης για τη στεγανοποίηση των εξωτερικών χώρων;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isCustomerDryInformed); ?></strong></td>
			</tr>
			<tr>
				<td>Οπτική απεικόνηση του έργου με εμφανείς τους αρμούς διαστολής;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isOpticalImageOk); ?></strong></td>
			</tr>
			<tr>
				<td>Κόλλα εφαρμογής που χρησιμοποιήθηκε:</td>
				<td><strong><?php echo $data->glueUsed; ?></strong></td>
			</tr>
			<tr>
				<td>Διαστάσεις πλακιδίων και ποιότητα αυτών:</td>
				<td><strong><?php echo $data->tileSizeAndQuality; ?></strong></td>
			</tr>
			<tr>
				<td>Η ρητίνη επικάλυψης τοποθετήθηκε:</td>
				<td><strong><?php echo $data->resinOption; ?></strong></td>
			</tr>
			<tr>
				<td>Χρονικό διάστημα αναμονής από την διάστρωση του ελαφροσκυροδέματος μέχρι την τοποθέτηση των πλακιδίων:</td>
				<td><strong><?php echo $data->timeBetweenBetonAndTiles; ?></strong> μέρες</td>
			</tr>
			<tr>
				<td>Παραδόθηκε στον πελάτη φωτογραφικό υλικό των υδραυλικών σωληνώσεων;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->hasHydraulicPhotoDeliverd); ?></strong></td>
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
