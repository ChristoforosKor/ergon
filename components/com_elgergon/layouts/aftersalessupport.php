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
		<h3>After sales Συντήρησης</h3>

		<table class="table">
			<tr>
				<td>Έλεγχος επιφανειακής φθοράς και μικροτραυματισμού της ασφαλτικής μεμβράνης;</td>
                                <td><strong><?php echo CommonUtils::getYesNo($data->isSurfaceOk); ?></strong></td>
			</tr>
			<tr>
				<td>Έλεγχος συγκόλλησης ασφαλτικών μεμβρανών στις ενώσεις τους;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isBondageMembraneOk); ?></strong></td>
			</tr>
			<tr>
				<td>Έλεγχος της βαφής προστασίας των ενώσεων των ασφαλτικών μεμβρανών;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isBondageMembraneColorOk); ?></strong></td>
			</tr>
			<tr>
				<td>Έλεγχος συγκόλλησης των ασφαλτικών μεμβρανών στις υδρορροές;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isBondageMembraneGutterOk); ?></strong></td>
			</tr>
			<tr>
				<td>Έλεγχος συγκόλλησης των ασφαλτικών μεμβρανών στους εξαεριστήρες;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isBondageMembraneAirOk); ?></strong></td>
			</tr>
			<tr>
				<td>Έλεγχος συγκόλλησης των ασφαλτικών μεμβρανών σε προεξέχοντα στοιχεία (βάσεις ηλιακού, κεραίας, σίδερα οπλισμού κλπ);</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isBondageMembraneOverhungOk); ?></strong></td>
			</tr>
			<tr>
				<td>Έλεγχος κατάστασης στηθαίων και σοβάδων.</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isPilarOk); ?></strong></td>
			</tr>
			<tr>
				<td>Έλεγχος κατάστασης μαστίχης σε περιμετρικές λάμες στερέωσης.</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isMastichOk); ?></strong></td>
			</tr>
			<tr>
				<td>Έλεγχος φραγής στομίων υδρορροών από φερτές ύλες.</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isGutterEntranceOk); ?></strong></td>
			</tr>
			<tr>
				<td>Θερμική απεικόνιση του χώρου;</td>
				<td><strong><?php echo CommonUtils::getYesNo($data->isThermalVisualOk); ?></strong></td>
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
                            <td style="width:45%;min-height:5em">O παραδίδων</td>
                            <td style="width:45%;min-height:5em" >Ο παραλαβών<td>
                        </tr>
		</table>

		<div class="clear-fix">&nbsp;</div>

                 <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?> 
	</div>
</div>
