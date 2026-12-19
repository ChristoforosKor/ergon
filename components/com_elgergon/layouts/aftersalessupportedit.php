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
    $form = $forms['aftersalessupport'];
    
?>
<div class="elg">
    <form id="adminForm" action="<?php echo  $this->commonUrl . '&controller=' .  $this->basicData['view'].'save'  ?>" method="post">
        <?php
            echo $form->getInput('id');
            echo $form->getInput('idProjectState');
            echo JHtml::_('form.token');
        ?>
        <div class="form">
             <div class="elg-sections">
                <h3>After sales Συντήρησης</h3>

				<div class="formelm">
                    <label class="">Έλεγχος επιφανειακής φθοράς και μικροτραυματισμού της ασφαλτικής μεμβράνης;</label>
					 <?php echo $form->getInput('isSurfaceOk') ?>
				</div>

				<div class="formelm">
                    <label class="">Έλεγχος συγκόλλησης ασφαλτικών μεμβρανών στις ενώσεις τους;</label>
					 <?php echo $form->getInput('isBondageMembraneOk') ?>
				</div>

				<div class="formelm">
                    <label class="">Έλεγχος της βαφής προστασίας των ενώσεων των ασφαλτικών μεμβρανών;</label>
					<?php echo $form->getInput('isBondageMembraneColorOk') ?>
				</div>

				<div class="formelm">
                    <label class="">Έλεγχος συγκόλλησης των ασφαλτικών μεμβρανών στις υδρορροές;</label>
					<?php echo $form->getInput('isBondageMembraneGutterOk') ?>
				</div>

				<div class="formelm">
                    <label class="">Έλεγχος συγκόλλησης των ασφαλτικών μεμβρανών στους εξαεριστήρες;</label>
					<?php echo $form->getInput('isBondageMembraneAirOk') ?>
				</div>

				<div class="formelm">
                    <label class="">Έλεγχος συγκόλλησης των ασφαλτικών μεμβρανών σε προεξέχοντα στοιχεία (βάσεις ηλιακού, κεραίας, σίδερα οπλισμού κλπ);</label>
					<?php echo $form->getInput('isBondageMembraneOverhungOk') ?>
				</div>

				<div class="formelm">
                    <label class="">Έλεγχος κατάστασης στηθαίων και σοβάδων</label>
					<?php echo $form->getInput('isPilarOk') ?>
				</div>

				<div class="formelm">
                    <label class="">Έλεγχος κατάστασης μαστίχης σε περιμετρικές λάμες στερέωσης</label>
					<?php echo $form->getInput('isMastichOk') ?>
				</div>

				<div class="formelm">
                                    <label class="">Έλεγχος φραγής στομίων υδρορροών από φερτές ύλες</label>
                                    <?php echo $form->getInput('isGutterEntranceOk') ?>
				</div>
				
				<div class="formelm">
                                <label class="">Θερμική απεικόνιση του χώρου;</label>
					<?php echo $form->getInput('isThermalVisualOk') ?>
				</div>

				<div class="formelm">
					<label class="">Ταμπέλα τοποθετήθηκε;</label>
					<?php echo $form->getInput('isSignPlacedOk') ?>
				</div>

				<div class="formelm">
                                    <label class="">Τα απορρίματα εναποτέθηκαν σε:</label>
					<?php echo $form->getInput('idGarbagePlace') ?>
				</div>
                                <div class="clearfix" >&nbsp</div>
                                <div class="formelm c2" >
                                     <?php echo $form->getLabel('afComments') . $form->getInput('afComments') ?>
                                </div>
                </div>

            <div class="clear-fix">&nbsp;</div>

			<hr>

			<button onclick="" type="submit" class="btn btn-primary no-print">ΚΑΤΑΧΩΡIΣΗ</button>
			<a href="javascript:history.back()" class="btn pull-right no-print">Επιστροφή</a>
		</div>
    </form>
</div>
