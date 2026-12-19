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
		<h3>After sales Σταμπωτών δαπέδων</h3>
 <?php if($data != null) : 
                     include JPATH_COMPONENT_SITE .'/layouts/aftersalesintro.php';
                    ?>
		<table class="table">
			<tr>
				<td>Ποιότητα σκυροδέματος</td>
				<td><?php echo $data->betonType ?></td>
			</tr>
			<tr>
				<td>Εργοστάσιο σκυροδέματος</td>
				<td><strong><?php echo $data->betonFactory ?></strong></td>
			</tr>
			<tr>
				<td><span class="subelement">Φωτογραφήθηκε το δελτίο αποστολής;</span></td>
				<td><strong><?php echo $data->isShipmentPhotoOk ?></strong></td>
			</tr>
			<tr>
				<td>Ποσότητα σκυροδέματος που χρησιμοποιήθηκε:</td>
				<td><strong><?php echo $data->betonQuantity ?></strong> m³</td>
			</tr>
			<tr>
				<td>Ποσότητα ινών που χρησιμοποιήθηκε:</td>
				<td><strong><?php echo $data->fiberQuantity ?></strong> τμχ</td>
			</tr>
			<tr>
				<td>Χρώμα σταμπτωτού δαπέδου:</td>
				<td><strong><?php echo $data->color ?></strong></td>
			</tr>
			<tr>
				<td>Αραίωση του βερνικιού:</td>
				<td><strong><?php echo $data->dilution ?></strong> %</td>
			</tr>
			<tr>
				<td>Θερμοκρασία κατά τη διάστρωση του σκυροδέματος:</td>
				<td><strong><?php echo $data->tempereratureBeton ?></strong> °C</td>
			</tr>
			<tr>
				<td>Θερμοκρασία κατά τη διάρκεια του φινιρίσματος:</td>
				<td><strong><?php echo $data->temperatureFinishing ?></strong> °C</td>
			</tr>
			<tr>
				<td>Υγρασία του υποστρώματος κατά τη διάρκεια του φινιρίσματος:</td>
				<td><strong><?php echo $data->moistureDuringFinish ?></strong> %</td>
			</tr>
			<tr>
				<td>Χρόνος αναμονής από το πλύσιμο του δαπέδου μέχρι το φινίρισμά του:</td>
				<td><strong><?php echo $data->timeBetweenWashAndFinish ?></strong> μήνα</td>
			</tr>
			<tr>
				<td>Διαστασιολόγηση αρμών διαστολής</td>
				<td><strong><?php echo $data->jointDimension ?></strong></td>
			</tr>
			<tr>
				<td>Πραγματοποιήθηκαν αρμοί διαστολής στα φρεάτια;</td>
				<td><strong><?php echo $data->isJoinDimensionOk ?></strong></td>
			</tr>
			<tr>
				<td>Οπτική απεικόνιση του έργου;</td>
				<td><strong><?php echo $data->isOpticalVisual ?></strong></td>
			</tr>
			<tr>
				<td>Ταμπέλα τοποθετήθηκε;</td>
				<td><strong><?php echo $data->isSignPlaced ?></strong></td>
			</tr>
			<tr>
				<td>Τα απορρίματα εναποτέθηκαν σε:</td>
				<td><strong><?php echo $data->garbagePlace ?></strong></td>
			</tr>
                        <tr>
                            <td style="width:45%;min-height:5em">O παραδίδων</td>
                            <td style="width:45%;min-height:5em" >Ο παραλαβών<td>
                        </tr>
		</table>
  <?php endif; ?>
		<div class="clear-fix">&nbsp;</div>

		
                 <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?> 
	</div>
</div>
