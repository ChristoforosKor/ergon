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
		<h3>After sales Υδρορροές αλουμινίου</h3>
                   <?php if($data != null) : 
                        include JPATH_COMPONENT_SITE .'/layouts/aftersalesintro.php';
                       ?>
		<table class="table">
			<tr>
				<td>Τοποθετήθηκε αλουμινοσιλικόνη στις ενώσεις γωνιών / εσωτερικές - εξωτερικές;</td>
                                <td><strong><?php echo CommonUtils::getYesNo($data->isSiliconOK); ?></strong></td>
			</tr>
			<tr>
				<td>Τοποθετήθηκε στα ίδια σημεία μονωτικό πολυουρεθανικής βάσης;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isPolyourethanOk) ?></strong></td>
			</tr>
			<tr>
				<td>Πραγματοποιήθηεκ έλεγχος για το αν η σχάρα αλουμινίου τοποθετήθηκε σωστά (αν υπήρχαν κενά και να έχει τοποθετηθεί σύρμα);</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isGradePlacedOk) ?></strong></td>
			</tr>
			<tr>
				<td>Τοποθετήθηκαν φυλλοσυλλέκτες στις υδρορροές;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isGutterCollectorOk )?></strong></td>
			</tr>
			<tr>
				<td>Η στήριξη της υδρορροής πραγματοποιήθηεκ με στήριγμα:</td>
				<td><strong><?php echo $data->supportType ?></strong></td>
			</tr>
			<tr>
				<td>Η απόσταση μεταξύ των στηρισμάτων είναι:</td>
				<td><strong><?php echo $data->supportDistance ?></strong> μέτρο</td>
			</tr>
			<tr>
				<td>Το κεραμίδι απέχει από την υδρορροή:</td>
				<td><strong><?php echo $data->tileGutterDistance ?></strong> μέτρο</td>
			</tr>
			<tr>
				<td>Σε περίπτωση μη τοποθέτησης σχάρας αλουμινίου ο πελάτης ενημερώθηκε για την εκκαθάριση της υδρορροής κάθε χρόνο;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isNotGradeInformed) ?></strong></td>
			</tr>
			<tr>
				<td>Οι υδρορροές (κάθετες-οριζόντιες) ελέγχθηκαν για την αρτιότητά τους; (είναι καθαρές και όχι χτυπημένες)</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isGutterChecked) ?></strong></td>
			</tr>
			<tr>
				<td>Πραγματοποιήθηκε παρουσία του πελάτη έλεγχος με λάστιχο για τη σωστή τοποθέτηση της υδρορροής;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isGutterCheckedOnCustomer) ?></strong></td>
			</tr>
			<tr>
				<td>Οπτική απεικόνιση του έργου;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isOpticalImageOk); ?></strong></td>
			</tr>
			<tr>
				<td>Ταμπέλα τοποθετήθηκε;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isSignPlacedOk); ?></strong></td>
			</tr>
			<tr>
				<td>Τα απορρίματα εναποτέθηκαν σε:</td>
				<td><strong><?php echo $data->garbagePlace?></strong></td>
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
                 <?php endif; ?>
	</div>
</div>
