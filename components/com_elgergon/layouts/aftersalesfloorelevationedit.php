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
?>
<div class="elg">
    <form id="adminForm" action="<?php echo  $this->commonUrl . '&controller=' .  $this->basicData['view'].'save'  ?>" method="post">
         <?php
            $forms = $this->state->get('forms');
            $form = $forms['aftersalesfloorelevation'];
            echo $form->getInput('id');
            echo $form->getInput('idProjectState');
            echo JHtml::_('form.token');
        ?>
        <div class="form">
             <div class="elg-sections c3">
                <h3>After sales Υπερύψωση δαπέδου</h3>

				<div class="formelm">
                    <label class=""for="f-01">Ημερομηνία παραγωγής προϊόντος</label> 
                    <?php echo $form->getInput('productionDate'); ?> 
                    
                    
				</div>

				<div class="formelm">
                                    <label class="">Carbobeton :</label>
					<?php echo $form->getInput('idCarbobeton'); ?>
				</div>

				<div class="formelm">
                    <label class="">Τοποθέτηση περιμετρικής ταινία:</label>
					<?php echo $form->getInput('isPerimetricFilmOk'); ?>
				</div>

				<div class="formelm">
                    <label class="">Πραγματοποίηση αρμών διαστολής σε εσωτερικούς χώρους > 24m²</label>
					<?php echo $form->getInput('isJointInternalOk'); ?>
					<div class="subelement">
						<?php echo $form->getInput('internalJointPlace'); ?>
					</div>
				</div>

				<div class="formelm">
                    <label class="">Πραγματοποίηση αρμών διαστολής σε εξωτερικούς χώρους > 16m²</label>
					<?php echo $form->getInput('isJointExternalOk'); ?>
					<div class="subelement">
						<label class="" for="f-08">Αναφέρετε σε ποιούς χώρους</label> <?php echo $form->getInput('extrnalJointPlace'); ?>
					</div>
				</div>

				<div class="formelm">
                    <label class="">Πραγματοποιήθηκε έλεγχος των υδρορροών για το αν είναι βουλωμένες;</label>
					 <?php echo $form->getInput('isGutterCheckOk'); ?>
				</div>

				<div class="formelm">
                    <label class="">Ενημερώθηκε ο πελάτης για τη στεγανοποίηση των εξωτερικών χώρων;</label>
					 <?php echo $form->getInput('isCustomerDryInformed'); ?>
				</div>

				<div class="formelm">
                    <label class="">Οπτική απεικόνηση του έργου με εμφανείς τους αρμούς διαστολής;</label>
					<?php echo $form->getInput('isOpticalImageOk'); ?>
				</div>

				<div class="formelm">
                    <label class="" for="f-14">Κόλλα εφαρμογής που χρησιμοποιήθηκε</label> <?php echo $form->getInput('glueUsed'); ?>
				</div>

				<div class="formelm">
                    <label class="" for="f-15">Διαστάσεις πλακιδίων και ποιότητα αυτών</label> <?php echo $form->getInput('tileSizeAndQuality'); ?>
				</div>

				<div class="formelm">
                    <label class="">Η ρητίνη επικάλυψης τοποθετήθηκε:</label>
					<?php echo $form->getInput('idResin'); ?>
				</div>

				<div class="formelm">
                    <label class="" for="f-18">Χρονικό διάστημα αναμονής από την διάστρωση του ελαφροσκυροδέματος μέχρι την τοποθέτηση των πλακιδίων</label> <?php echo $form->getInput('timeBetweenBetonAndTiles'); ?> μέρες
				</div>

				<div class="formelm">
                    <label class="">Παραδόθηκε στον πελάτη φωτογραφικό υλικό των υδραυλικών σωληνώσεων;</label>
					<?php echo $form->getInput('hasHydraulicPhotoDeliverd'); ?>
				</div>

				<div class="formelm">
					<label class="">Ταμπέλα τοποθετήθηκε;</label>
					<?php echo $form->getInput('isSignPlacedOk'); ?>
				</div>

				<div class="formelm">
                    <label class="">Τα απορρίματα εναποτέθηκαν σε:</label>
					<?php echo $form->getInput('idGarbagePlace'); ?>
				</div>
            </div>

            <div class="clear-fix">&nbsp;</div>

			<hr>

			<button onclick="" type="submit" class="btn btn-primary no-print">ΚΑΤΑΧΩΡΙΣΗ</button>
			<a href="javascript:history.back()" class="btn pull-right no-print">Επιστροφή</a>
		</div>
    </form>
</div>
