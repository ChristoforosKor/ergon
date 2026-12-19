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
 $forms = $this->state->get('forms');
 $form = $forms['aftersalesstampedfloor'];
?>
<div class="elg">
    <div id="elgerrors"></div>
    <form id="adminForm2" action="<?php echo  $this->commonUrl . '&controller=' .  $this->basicData['view'].'save'  ?>" method="post">
        <?php
            echo $form->getInput('id');
            echo $form->getInput('idProjectState');
            echo JHtml::_('form.token');
        ?>
        <div class="form">
             <div class="elg-sections">
                <h3>After sales Σταμπωτών δαπέδων</h3>

				<div class="formelm">
                    <label class="">Ποιότητα σκυροδέματος</label>
					<div class="subelement">
						<div class="formelm">
                                                    <label>Μπετό</label>
                                                    <?php echo $form->getInput('idBeto') ?>
						
						</div>
						<div class="formelm">
							<label>Γαρμπιλομπετό</label>
							  <?php echo $form->getInput('idGarbiloBeto') ?>
						</div>
					</div>
				</div>

				<div class="formelm">
                    <label class="" for="f-07">Εργοστάσιο σκυροδέματος</label> <input id="f-07" name="betonFactory" type="text">
					<div class="subelement">
						<label class="">Φωτογραφήθηκε το δελτίο αποστολής;</label>
						<?php echo $form->getInput('isShipmentPhotoOk') ?>
					</div>
				</div>

				<div class="formelm combo line-input">
                    <label class="" for="f-10">Ποσότητα σκυροδέματος που χρησιμοποιήθηκε:</label> <?php echo $form->getInput('betonQuantity') ?> m³
				</div>

				<div class="formelm combo line-input">
                    <label class="" for="f-11">Ποσότητα ινών που χρησιμοποιήθηκε:</label> <?php echo $form->getInput('fiberQuantity') ?> τμχ
				</div>

				<div class="formelm combo line-input">
                    <label class="" for="f-12">Χρώμα σταμπτωτού δαπέδου:</label> <?php echo $form->getInput('color') ?>
				</div>

				<div class="formelm combo line-input">
                    <label class="" for="f-13">Αραίωση του βερνικιού:</label><?php echo $form->getInput('dilution') ?> %
				</div>

				<div class="formelm combo line-input">
                    <label class="" for="f-14">Θερμοκρασία κατά τη διάστρωση του σκυροδέματος:</label> <?php echo $form->getInput('tempereratureBeton') ?>  °C
				</div>

				<div class="formelm combo line-input">
                    <label class="" for="f-15">Θερμοκρασία κατά τη διάρκεια του φινιρίσματος:</label> <?php echo $form->getInput('temperatureFinishing') ?> °C
				</div>

				<div class="formelm combo line-input">
                    <label class="" for="f-16">Υγρασία του υποστρώματος κατά τη διάρκεια του φινιρίσματος:</label> <?php echo $form->getInput('moistureDuringFinish') ?> %
				</div>

				<div class="formelm combo line-input">
                    <label class="" for="f-17">Χρόνος αναμονής από το πλύσιμο του δαπέδου μέχρι το φινίρισμά του:</label> <?php echo $form->getInput('timeBetweenWashAndFinish') ?> μέρες
				</div>

				<div class="formelm">
                    <label class="">Διαστασιολόγηση αρμών διαστολής</label>
					 <?php echo $form->getInput('idJointDimension'); ?> 
				</div>

				<div class="formelm">
                    <label class="">Πραγματοποιήθηκαν αρμοί διαστολής στα φρεάτια;</label>
					 <?php echo $form->getInput('idJointDimensionOk'); ?> 
				</div>

				<div class="formelm">
					<label class="">Ταμπέλα τοποθετήθηκε;</label>
					 <?php echo $form->getInput('isSignPlacedOk'); ?> 
				</div>

				<div class="formelm">
                    <label class="">Οπτική απεικόνιση του έργου;</label>
					 <?php echo $form->getInput('isOpticalVisual'); ?> 
				</div>

				<div class="formelm">
                    <label class="">Τα απορρίματα εναποτέθηκαν σε:</label>
					<?php echo $form->getInput('idGarbagePlace'); ?> 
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
