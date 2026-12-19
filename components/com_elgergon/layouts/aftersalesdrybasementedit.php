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
            $form = $forms['aftersalesdrybasement'];
            echo $form->getInput('id');
            echo $form->getInput('idProjectState');
            echo JHtml::_('form.token');
        ?>
        <div class="form">
             <div class="elg-sections">
                <h3>After sales Μόνωσης υπογείου</h3>

				<div class="formelm">
                    <label class="">Πραγματοποιήθηκε υδροβολή της επιφάνειας;</label>
					<?php echo $form->getInput('isJettingOk'); ?>
				</div>

				<div class="formelm">
                    <label class="">Απομακρύνθηκαν τυχόν φουρκέτες κλπ</label>
					<?php echo $form->getInput('isHairPinsRemoved'); ?>
				</div>

				<div class="formelm">
                    <label class="">Υπάρχει αντιδιαβρωτική προστασία των οπλισμών;</label>
					<?php echo $form->getInput('isAntiCorrosionExists'); ?>
				</div>

				<div class="formelm">
                    <label class="">Αναφέρετε μέθοδο που ακολουθήθηκε στους πλευρικούς αρμούς του κτιρίου</label>
					<?php echo $form->getInput('sideMethod'); ?>
				</div>
				
				<div class="formelm">
                    <label class="">Αρμοδιακοπή πραγματοποιήθηκε μεταξύ αρμού και στοιχείου;</label>
					<?php echo $form->getInput('isArmodiakopiComleted'); ?>
				</div>
				
				<div class="formelm">
                    <label class="">Η αποστραγγιστική μεμβράνη τοποθετήθηκε: </label>
					<?php echo $form->getInput('isDrainageCompleted'); ?>
				</div>
				
				<div class="formelm">
                    <label class="">Η στήριξη πραγματοποιήθηκε βάση προδιαγραφών / στήριξη με βύσματα…</label>
					<?php echo $form->getInput('isSupportStandrd'); ?>
				</div>
				
				<div class="formelm">
                    <label class="">Αναφέρετε τρόπο στήριξης της μεμβράνης στα σημεία επαφής με το έδαφος</label>
					<?php echo $form->getInput('supportType'); ?>
				</div>
				
				<div class="formelm">
                    <label class="">Πραγματοποιήθηκε οπτική απεικόνιση του έργου για κάθε φάση;</label>
					<?php echo $form->getInput('isOpticalVisualOk'); ?>
				</div>
				
				<div class="formelm">
					<label class="">Ταμπέλα τοποθετήθηκε;</label>
					<?php echo $form->getInput('isSignPlacedOk'); ?>
				</div>

				<div class="formelm">
                                    <label class="">Τα απορρίματα εναποτέθηκαν σε:</label>
					<?php echo $form->getInput('idGarbagePlace'); ?>
				</div>
                 <div class="clearfix" >&nbsp</div>
                                <div class="formelm c2">
                                  
                                    <?php echo $form->getLabel('afComments') . $form->getInput('afComments'); ?>
				</div>
            </div>

            <div class="clear-fix">&nbsp;</div>

			<hr>

			<button onclick="" type="submit" class="btn btn-primary no-print">ΚΑΤΑΧΩΡΙΣΗ</button>
			<a href="javascript:history.back()" class="btn pull-right no-print">Επιστροφή</a>
		</div>
    </form>
</div>
