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
            
		<h3>After sales Θερμομόνωση - Στεγανοποίηση με ασφαλτικές</h3>
                <?php if($data != null) : 
                     include JPATH_COMPONENT_SITE .'/layouts/aftersalesintro.php';
                    ?>
		<table class="table">
			<tr>
				<td>Σημεία που χρειάζονται εποξειδική βαφή:</td>
                                <td><strong><?php echo $data->epoxydPoint ?></strong></td>
			</tr>
			<tr>
				<td>Υπάρχουν σωληνώσεις που χρειάζεται να ταπωθούν:</td>
                                <td><strong><?php echo CommonUtils::getYesNo($data->isTubeNeedTaped) ?></strong></td>
			</tr>
			<tr>
				<td>Το στηθαίο περιμετρικά του δώματος είναι:</td>
				<td><strong><?php echo $data->parapettype; ?></strong></td>
			</tr>
			<tr>
				<td>Χρειάζεται σοβάτισμα ή βαφή εξωτερικά;</td>
                                <td><strong><?php echo CommonUtils::getYesNo($data->isPillarPaintNeeded); ?></strong></td>
			</tr>
			<tr>
				<td>Ειδικά σημεία που πρέπει να επισφραγιστούν με μαστίχη;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isMastichTapNeed); ?></strong>, <strong><?php echo $data->mastichpoint; ?></strong></td>
			</tr>
			<tr>
				<td>Υπάρχουν επικίνδυνα σημεία εισροής νερού στο δώμα που θέλουν κάλυψη;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isPointWaterCover); ?></strong></td>
			</tr>
			<tr>
				<td>Υπήρχε κάποιο πρόβλημα στα ταρατσομόλυβα;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isProblemRoofMoliva); ?></strong></td>
			</tr>
			<tr>
				<td>Τοποθετήθηκε ειδικό φύλλο αλουμινίου στις υδρορροές;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isAluminumGutterPlaced); ?></strong></td>
			</tr>
			<tr>
				<td>Υπάρχουν σημεία πάνω στο δώμα που λιμνάζουν νερά;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isPointWaterLake); ?></strong></td>
			</tr>
			<tr>
				<td>Ο σπόγγος που επικαλύπτει τις υδραυλικές-ηλεκτρολογικές σωληνώσεις αφαιρέθηκε;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isSpogRemoved); ?></strong></td>
			</tr>
			<tr>
				<td>Η ένωση του δώματος με όμορο κτίριο βρίσκεται σε:</td>
				<td><strong><?php echo $data->jointBesideLevels; ?></strong></td>
			</tr>
			<tr>
				<td>Έχουν τοποθετηθεί διπλά κομμάτια ασφαλτικής μεμβράνης λόγω κόπωσης;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isDoubleMembrane); ?></strong></td>
			</tr>
			<tr>
				<td>Πραγματοποιήθηκε καθαρισμός του έργου μετά την ολοκλήρωσή του;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isCleanUpOk); ?></strong></td>
			</tr>
			<tr>
				<td>Οι σκάλες καθαρίστηκαν εφόσον είναι απαραίτητο;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isLadderCleaned); ?></strong></td>
			</tr>
			<tr>
				<td>Οπτική απεικόνιση του έργου;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isOpticalVisualOk); ?></strong></td>
			</tr>
			<tr>
				<td>Ταμπέλα τοποθετήθηκε;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isSignPlaced); ?></strong></td>
			</tr>
			<tr>
				<td>Τα απορρίματα εναποτέθηκαν σε:</td>
				<td><strong><?php echo $data->garbagePlace; ?></strong></td>
			</tr>
                        <tr>
				<td colspan="2" >Παρατηρήσεις:</td>
                        </tr>
                        <tr>
				<td  colspan="2" ><?php echo $data->afComments; ?></td>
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
