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
            $form = $forms['aftersalesgutter'];
            echo $form->getInput('id');
            echo $form->getInput('idProjectState');
            echo JHtml::_('form.token');
        ?>
        <div class="form">
             <div class="elg-sections c3">
                <h3>After sales Υδρορροές αλουμινίου</h3>

				<div class="formelm">
                    <label class="">Τοποθετήθηκε αλουμινοσιλικόνη στις ενώσεις γωνιών / εσωτερικές - εξωτερικές;</label>
                    <?php echo $form->getInput('isSiliconOk'); ?>
				</div>

				<div class="formelm">
                    <label class="">Τοποθετήθηκε στα ίδια σημεία μονωτικό πολυουρεθανικής βάσης;</label>
					  <?php echo $form->getInput('isPolyourethanOk'); ?>
				</div>

				<div class="formelm">
                    <label class="">Πραγματοποιήθηεκ έλεγχος για το αν η σχάρα αλουμινίου τοποθετήθηκε σωστά (αν υπήρχαν κενά και να έχει τοποθετηθεί σύρμα);</label>
					 <?php echo $form->getInput('isGradePlacedOk'); ?>
				</div>

				<div class="formelm">
                    <label class="">Τοποθετήθηκαν φυλλοσυλλέκτες στις υδρορροές;</label>
					 <?php echo $form->getInput('isGutterCollectorOk'); ?>
				</div>

				<div class="formelm">
                    <label class="">Η στήριξη της υδρορροής πραγματοποιήθηεκ με στήριγμα:</label>
					<?php echo $form->getInput('idSupportType'); ?>
				</div>

				<div class="formelm">
                    <label class="">Η απόσταση μεταξύ των στηρισμάτων είναι:</label>
					<?php echo $form->getInput('idSupportDistance'); ?>
				</div>

				<div class="formelm  combo line-input">
                    <label class="" for="f-18">Το κεραμίδι απέχει από την υδρορροή</label> <?php echo $form->getInput('tileGutterDistance'); ?>
				</div>

				<div class="formelm">
                    <label class="">Σε περίπτωση μη τοποθέτησης σχάρας αλουμινίου ο πελάτης ενημερώθηκε για την εκκαθάριση της υδρορροής κάθε χρόνο;</label>
					<?php echo $form->getInput('isNotGradeInformed'); ?>
				</div>

				<div class="formelm">
                    <label class="">Οι υδρορροές (κάθετες-οριζόντιες) ελέγχθηκαν για την αρτιότητά τους; (είναι καθαρές και όχι χτυπημένες)</label>
					<?php echo $form->getInput('isGutterChecked'); ?>
				</div>

				<div class="formelm">
                    <label class="">Πραγματοποιήθηκε παρουσία του πελάτη έλεγχος με λάστιχο για τη σωστή τοποθέτηση της υδρορροής;</label>
					<?php echo $form->getInput('isGutterCheckedOnCustomer'); ?>
				</div>

				<div class="formelm">
                    <label class="">Οπτική απεικόνιση του έργου;</label>
					<?php echo $form->getInput('isOpticalImageOk'); ?>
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
