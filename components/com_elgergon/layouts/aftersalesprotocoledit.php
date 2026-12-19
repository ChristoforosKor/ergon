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
            $form = $forms['aftersalesprotocol'];
            echo $form->getInput('id');
            echo $form->getInput('idProjectState');
            echo JHtml::_('form.token');
        ?>
       
        <div class="form"  >
             <div class="elg-sections">
                <h3>After sales Θερμομόνωση - Στεγανοποίηση με ασφαλτικές</h3>

				<div class="formelm">
                    <label class="">Υπάρχουν σημεία που χρειάζονται εποξειδική βαφή;</label>
                    <?php echo  $form->getInput('isEpoxydeNeed;'); ?>
					
						 <?php echo  $form->getInput('idEpoxydPoint'); ?>
					
				</div>

				<div class="formelm">
                    <label class="">Υπάρχουν σωληνώσεις που χρειάζεται να ταπωθούν;</label>
					<?php echo  $form->getInput('isTubeNeedTaped;'); ?>
					
						<?php echo  $form->getInput('isTubeNeedTaped'); ?>
					
				</div>

				<div class="formelm">
                    <label class="">Το στηθαίο περιμετρικά του δώματος είναι:</label>
					<?php echo  $form->getInput('idParapetPoint'); ?>
				</div>

				<div class="formelm">
                    <label class="">Χρειάζεται σοβάτισμα ή βαφή εξωτερικά;</label>
					<?php echo  $form->getInput('isPillarPaintNeeded'); ?>
				</div>

				<div class="formelm">
                    <label class="">Ειδικά σημεία που πρέπει να επισφραγιστούν με μαστίχη;</label>
					<?php echo  $form->getInput('isMastichTapNeed'); ?>
					<div class="subelement">
						<?php echo  $form->getInput('idMastichPoint'); ?>
					</div>
				</div>

				<div class="formelm">
                    <label class="">Υπάρχουν επικίνδυνα σημεία εισροής νερού στο δώμα που θέλουν κάλυψη;</label>
					<?php echo  $form->getInput('isPointWaterCover'); ?>
				</div>

				<div class="formelm">
                    <label class="">Υπήρχε κάποιο πρόβλημα στα ταρατσομόλυβα;</label>
					<?php echo  $form->getInput('isProblemRoofMoliva'); ?>
				</div>

				<div class="formelm">
                    <label class="">Τοποθετήθηκε ειδικό φύλλο αλουμινίου στις υδρορροές;</label>
					<?php echo  $form->getInput('isAluminumGutterPlaced'); ?>
				</div>

				<div class="formelm">
                    <label class="">Υπάρχουν σημεία πάνω στο δώμα που λιμνάζουν νερά;</label>
					<?php echo  $form->getInput('isPointWaterLake'); ?>
				</div>

				<div class="formelm">
                    <label class="">Ο σπόγγος που επικαλύπτει τις υδραυλικές-ηλεκτρολογικές σωληνώσεις αφαιρέθηκε;</label>
					<?php echo  $form->getInput('isSpogRemoved'); ?>
				</div>

				<div class="formelm">
                    <label class="">Η ένωση του δώματος με όμορο κτίριο βρίσκεται σε:</label>
					<?php echo  $form->getInput('idBesidePoint'); ?>
				</div>

				<div class="formelm">
                    <label class="">Έχουν τοποθετηθεί διπλά κομμάτια ασφαλτικής μεμβράνης λόγω κόπωσης;</label>
					<?php echo  $form->getInput('isDoubleMembrane'); ?>
				</div>

				<div class="formelm">
                    <label class="">Πραγματοποιήθηκε καθαρισμός του έργου μετά την ολοκλήρωσή του;</label>
					<?php echo  $form->getInput('isCleanUpOk'); ?>
				</div>

				<div class="formelm">
                    <label class="">Οι σκάλες καθαρίστηκαν εφόσον είναι απαραίτητο;</label>
					<?php echo  $form->getInput('isLadderCleaned'); ?>
				</div>

				<div class="formelm">
                    <label class="">Οπτική απεικόνιση του έργου;</label>
					<?php echo  $form->getInput('isOpticalVisualOk'); ?>
				</div>

				<div class="formelm">
					<label class="">Ταμπέλα τοποθετήθηκε;</label>
					<?php echo  $form->getInput('isSignPlaced'); ?>
				</div>

				<div class="formelm">
                    <label class="">Τα απορρίματα εναποτέθηκαν σε:</label>
					<?php echo  $form->getInput('idGarbagePlace'); ?>
				</div>
                <div class="clearfix" >&nbsp</div>
                  
                    <div class="formelm c2" >
                       <?php echo $form->getLabel('afComments') . $form->getInput('afComments') ?>
                    </div>
                
                                
        </div>

            <div class="clear-fix">&nbsp;</div>

			<hr>

			<button onclick="" type="submit" class="btn btn-primary no-print">ΚΑΤΑΧΩΡΙΣΗ</button>
			<a href="javascript:history.back()" class="btn pull-right no-print">Επιστροφή</a>
		</div>
    </form>
</div>
