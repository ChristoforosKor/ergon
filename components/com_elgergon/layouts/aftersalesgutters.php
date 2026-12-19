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
    <form id="adminForm" action="" method="post">
        <div class="form">
             <div class="elg-sections c3">
                <h3>After sales Υδρορροές αλουμινίου</h3>

				<div class="formelm">
                    <label class="">Τοποθετήθηκε αλουμινοσιλικόνη στις ενώσεις γωνιών / εσωτερικές - εξωτερικές;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-01" id="f-01"><label for="f-01">Ναι</label>
						<input type="radio" value="0" name="r-01" id="f-02"><label for="f-02">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Τοποθετήθηκε στα ίδια σημεία μονωτικό πολυουρεθανικής βάσης;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-02" id="f-03"><label for="f-03">Ναι</label>
						<input type="radio" value="0" name="r-02" id="f-04"><label for="f-04">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Πραγματοποιήθηεκ έλεγχος για το αν η σχάρα αλουμινίου τοποθετήθηκε σωστά (αν υπήρχαν κενά και να έχει τοποθετηθεί σύρμα);</label>
					<fieldset class="radio">
						<input type="radio" value="0" name="r-03" id="f-06"><label for="f-06">τούβλο</label>
						<input type="radio" value="1" name="r-03" id="f-07"><label for="f-07">μπετό</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Τοποθετήθηκαν φυλλοσυλλέκτες στις υδρορροές;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-04" id="f-10"><label for="f-10">Ναι</label>
						<input type="radio" value="0" name="r-04" id="f-11"><label for="f-11">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Η στήριξη της υδρορροής πραγματοποιήθηεκ με στήριγμα:</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-05" id="f-12"><label for="f-12">κεραμιδιού</label>
						<input type="radio" value="2" name="r-05" id="f-13"><label for="f-13">εσωτερικό hold</label>
						<input type="radio" value="3" name="r-05" id="f-14"><label for="f-14">από στηθαίο</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Η απόσταση μεταξύ των στηρισμάτων είναι:</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-06" id="f-15"><label for="f-15">30cm</label>
						<input type="radio" value="0" name="r-06" id="f-16"><label for="f-16">40cm</label>
						<input type="radio" value="0" name="r-06" id="f-17"><label for="f-17">50cm</label>
					</fieldset>
				</div>

				<div class="formelm  combo line-input">
                    <label class="" for="f-18">Το κεραμίδι απέχει από την υδρορροή</label> <input id="f-18" name="f-18" type="text">
				</div>

				<div class="formelm">
                    <label class="">Σε περίπτωση μη τοποθέτησης σχάρας αλουμινίου ο πελάτης ενημερώθηκε για την εκκαθάριση της υδρορροής κάθε χρόνο;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-08" id="f-19"><label for="f-19">Ναι</label>
						<input type="radio" value="0" name="r-08" id="f-20"><label for="f-20">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Οι υδρορροές (κάθετες-οριζόντιες) ελέγχθηκαν για την αρτιότητά τους; (είναι καθαρές και όχι χτυπημένες)</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-09" id="f-21"><label for="f-21">Ναι</label>
						<input type="radio" value="0" name="r-09" id="f-22"><label for="f-22">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Πραγματοποιήθηκε παρουσία του πελάτη έλεγχος με λάστιχο για τη σωστή τοποθέτηση της υδρορροής;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-10" id="f-23"><label for="f-23">Ναι</label>
						<input type="radio" value="0" name="r-10" id="f-24"><label for="f-24">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Οπτική απεικόνιση του έργου;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-15" id="f-32"><label for="f-32">Ναι</label>
						<input type="radio" value="0" name="r-15" id="f-33"><label for="f-33">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
					<label class="">Ταμπέλα τοποθετήθηκε;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-16" id="f-34"><label for="f-34">Ναι</label>
						<input type="radio" value="0" name="r-16" id="f-35"><label for="f-35">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Τα απορρίματα εναποτέθηκαν σε:</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-17" id="f-36"><label for="f-36">κάδο στο έργο</label>
						<input type="radio" value="0" name="r-17" id="f-37"><label for="f-37">κάδο στη εταιρεία</label>
					</fieldset>
				</div>
            </div>

            <div class="clear-fix">&nbsp;</div>

			<hr>

			<button onclick="" type="submit" class="btn btn-primary no-print">ΚΑΤΑΧΩΡΗΣΗ</button>
			<a href="#" class="btn pull-right no-print">Επιστροφή</a>
		</div>
    </form>
</div>
