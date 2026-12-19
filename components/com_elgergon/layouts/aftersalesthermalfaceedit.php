<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
defined('_JEXEC') or die('Restricted access');

/**
 * Customer layout.
 * @package e-logism.joomla;
 * @subpackage layouts
 * @author Christoforos J. Korifidis
 *
 */
?>
<div class="elg">
    <form id="adminForm" action="<?php echo $this->commonUrl . '&controller=' . $this->basicData['view'] . 'save' ?>" method="post">
        <?php
        $forms = $this->state->get('forms');
        $form = $forms['aftersalesthermalface'];
        echo $form->getInput('id');
        echo $form->getInput('idProjectState');
        echo JHtml::_('form.token');
        ?>

        <div class="form"  >
            <div class="elg-sections">
                <h3>After sales Θερμοπρόσωψη</h3>

                <div class="formelm">
                    <label class="">Οι λαμπάδες έχουν τοποθετηθεί;</label>
                    <?php echo $form->getInput('areLambadesOk'); ?>
                </div>
                
                 <div class="formelm">
                    <label class="">Η επιφάνεια που επενδύθηκε ήταν από:</label>
                    <?php echo $form->getInput('idCoverAreaMaterial'); ?>
                </div>
                <div class="formelm">
                    <label class="">Το σημείο επαφής μεταξύ θερμοπρόσωψης και μαρμαροποδιών έχει στεγανοποιηθεί;</label>
                    <?php echo $form->getInput('isMarblePointDry'); ?>
                </div>
                 <div class="formelm">
                    <label class="">Έχει ενημερωθεί ο πελάτης για τους κανονισμούς τοποθέτησης πλακιδίων;</label>
                    <?php echo $form->getInput('isFloorFillOk'); ?>
                </div>
                <div class="formelm">
                    <label class="">Έχει ενημερωθεί ο πελάτης για τους κανονισμούς τοποθέτησης πλακιδίων;</label>
                    <?php echo $form->getInput('isCustomerRegulationInformed'); ?>
                </div>
                <div class="formelm">
                    <label class="">Έχει ενημερωθεί ο πελάτης ότι στο βατό δώμα πρίν την τοποθέτηση πλακιδίων οφείλει να σταγανοποιήσει την τσιμεντοκονία του;</label>
                    <?php echo $form->getInput('isCustomerVatoInformed'); ?>
                </div>
                  <div class="formelm">
                    <label class="">Στο τελείωμα της θερμοπρόσωψης που δεν τοποθετήθηκε μάρμαρο και εφόσον απαιτείται έγινε στεγανοποίηση;</label>
                    <?php echo $form->getInput('isDryIfNeededOk'); ?>
                </div>
                <div class="formelm">
                    <label class="">Υπάρχουν σωληνώσεις κεραίες που εκγιβωτίζονται μέσα στην θερμοπρόσωψη;</label>
                    <?php echo $form->getInput('isTubeAntennas'); ?>
                </div>
                <div class="formelm">
                    <label class="">Στο χαμηλότερα σημείο της θερμοπρόσωψης τοποθετήθηκε πλέγμα πίσω από την πολυστερίνη;</label>
                    <?php echo $form->getInput('isLowerPolysterineOk'); ?>
                </div>
                <div class="formelm">
                    <label class="">Σημεία που πρέπει να επισφραγιστούν με επαλοιφόμενο στεγανοποιητικό μονωτικό υλικό;</label>
                    <?php echo $form->getInput('isMastichTapNeed'); ?>
                    <div class="subelement">
                        <?php echo $form->getInput('idMastichPoint'); ?>
                    </div>
                </div>
                 <div class="formelm">
                    <label class="">Στο χαμηλότερα σημείο της θερμοπρόσωψης τοποθετήθηκε πλέγμα πίσω από την πολυστερίνη;</label>
                    <?php echo $form->getInput('isLowerPolysterineOk'); ?>
                </div>
                <div class="formelm">
                    <label class="">Τοποθετήθηκαν βύσματα;</label>
                    <?php echo $form->getInput('isVismataOk'); ?>
                </div>	

                <div class="formelm">
                    <label class="">Πραγματοποιήθηκε καθαρισμός περιμετρικά του έργου μετά την ολοκλήρωσή του;</label>
                    <?php echo $form->getInput('isCleanUpOk'); ?>
                </div>
                 <div class="formelm">
                    <label class="">Τι κόλλα χρησιμοποιήθηκε</label>
                    <?php echo $form->getInput('gluekind'); ?>
                </div>

                <div class="formelm">
                    <label class="">Θερμική απεικόνιση του έργου;</label>
                    <?php echo $form->getInput('isThermalVisualOk'); ?>
                </div>
                 <div class="formelm">
                    <label class="">Στις ακμές των ανοιγμάτων τοποθετήθηκαν πλέγματα;</label>
                    <?php echo $form->getInput('isEdgeOk'); ?>
                </div>
                <div class="formelm">
                    <label class="">Οπτική απεικόνιση του έργου;</label>
                    <?php echo $form->getInput('isOpticalVisualOk'); ?>
                </div>
                <div class="formelm">
                    <label class="">Ακολουθήθηκε η ορθή μέθοδος τοποθέτησης πολυστερίνης στις ακμές των ανοιγμάτων;</label>
                    <?php echo $form->getInput('isEdgeRightMethodOk'); ?>
                </div>
                <div class="formelm">
                    <label class="">Ταμπέλα τοποθετήθηκε;</label>
                    <?php echo $form->getInput('isSignPlaced'); ?>
                </div>
                 <div class="formelm">
                    <label class="">Τι σύστημα τοποθετήθηκε;</label>
                    <?php echo $form->getInput('idSystemType'); ?>
                </div>
                <div class="formelm">
                    <label class="">Τα απορρίματα εναποτέθηκαν σε:</label>
                    <?php echo $form->getInput('idGarbagePlace'); ?>
                </div>
                 <div class="formelm">
                    <label class="">Κωδ. απόχρωσης και τύπος σοβά:</label>
                    <?php echo $form->getInput('colorcode'); ?>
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
