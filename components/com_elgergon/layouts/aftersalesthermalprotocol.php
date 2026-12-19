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
                <h3>After sales Θερμομόνωση - Στεγανοποίηση με ασφαλτικές</h3>

				<div class="formelm">
                    <label class="">Υπάρχουν σημεία που χρειάζονται εποξειδική βαφή;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-01" id="f-01"><label for="f-01">Ναι</label>
						<input type="radio" value="0" name="r-01" id="f-02"><label for="f-02">Όχι</label>
					</fieldset>
					<div class="subelement">
						<fieldset class="checkbox">
							<input type="checkbox" value="0" name="check-01" id="check-01"><label for="check-01">Βάσεις (Ηλιακά …)</label>
							<input type="checkbox" value="0" name="check-02" id="check-02"><label for="check-02">Κεραία</label>
							<input type="checkbox" value="0" name="check-03" id="check-03"><label for="check-03">Δορυφορικό πιάτο</label>
							<input type="checkbox" value="0" name="check-04" id="check-04"><label for="check-04">Κάγκελα</label>
							<input type="checkbox" value="0" name="check-05" id="check-05"><label for="check-05">Κολώνες</label>
						</fieldset>
					</div>
				</div>

				<div class="formelm">
                    <label class="">Υπάρχουν σωληνώσεις που χρειάζεται να ταπωθούν;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-02" id="f-03"><label for="f-03">Ναι</label>
						<input type="radio" value="0" name="r-02" id="f-04"><label for="f-04">Όχι</label>
					</fieldset>
					<div class="subelement">
						<label class="" for="f-05">Σχόλια</label><input type="text" value="" id="f-05" name="f-05">
					</div>
				</div>

				<div class="formelm">
                    <label class="">Το στηθαίο περιμετρικά του δώματος είναι:</label>
					<fieldset class="radio">
						<input type="radio" value="0" name="r-03" id="f-06"><label for="f-06">τούβλο</label>
						<input type="radio" value="1" name="r-03" id="f-07"><label for="f-07">μπετό</label>
						<input type="radio" value="2" name="r-03" id="f-08"><label for="f-08">μάρμαρο</label>
						<input type="radio" value="3" name="r-03" id="f-09"><label for="f-09">αλφαμπλόκ</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Χρειάζεται σοβάτισμα ή βαφή εξωτερικά;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-04" id="f-10"><label for="f-10">Ναι</label>
						<input type="radio" value="0" name="r-04" id="f-11"><label for="f-11">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Ειδικά σημεία που πρέπει να επισφραγιστούν με μαστίχη;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-05" id="f-12"><label for="f-12">Ναι</label>
						<input type="radio" value="0" name="r-05" id="f-13"><label for="f-13">Όχι</label>
					</fieldset>
					<div class="subelement">
						<fieldset class="checkbox">
							<input type="checkbox" value="0" name="check-06" id="check-06"><label for="check-06">φωταγωγός</label>
							<input type="checkbox" value="0" name="check-07" id="check-07"><label for="check-07">σωληνώσεις</label>
							<input type="checkbox" value="0" name="check-08" id="check-08"><label for="check-08">Κάγκελα</label>
						</fieldset>
					</div>
				</div>

				<div class="formelm">
                    <label class="">Υπάρχουν επικίνδυνα σημεία εισροής νερού στο δώμα που θέλουν κάλυψη;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-06" id="f-14"><label for="f-14">Ναι</label>
						<input type="radio" value="0" name="r-06" id="f-15"><label for="f-15">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Υπήρχε κάποιο πρόβλημα στα ταρατσομόλυβα;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-07" id="f-16"><label for="f-16">Ναι</label>
						<input type="radio" value="0" name="r-07" id="f-17"><label for="f-17">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Τοποθετήθηκε ειδικό φύλλο αλουμινίου στις υδρορροές;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-08" id="f-18"><label for="f-18">Ναι</label>
						<input type="radio" value="0" name="r-08" id="f-19"><label for="f-19">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Υπάρχουν σημεία πάνω στο δώμα που λιμνάζουν νερά;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-09" id="f-20"><label for="f-20">Ναι</label>
						<input type="radio" value="0" name="r-09" id="f-21"><label for="f-21">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Ο σπόγγος που επικαλύπτει τις υδραυλικές-ηλεκτρολογικές σωληνώσεις αφαιρέθηκε;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-10" id="f-22"><label for="f-22">Ναι</label>
						<input type="radio" value="0" name="r-10" id="f-23"><label for="f-23">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Η ένωση του δώματος με όμορο κτίριο βρίσκεται σε:</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-11" id="f-24"><label for="f-24">ψηλότερα</label>
						<input type="radio" value="0" name="r-11" id="f-25"><label for="f-25">χαμηλότερα</label>
						<label>από το σημείο εμφαρμογής της ασφαλτικής μεμβράνης</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Έχουν τοποθετηθεί διπλά κομμάτια ασφαλτικής μεμβράνης λόγω κόπωσης;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-12" id="f-26"><label for="f-26">Ναι</label>
						<input type="radio" value="0" name="r-12" id="f-27"><label for="f-27">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Πραγματοποιήθηκε καθαρισμός του έργου μετά την ολοκλήρωσή του;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-13" id="f-28"><label for="f-28">Ναι</label>
						<input type="radio" value="0" name="r-13" id="f-29"><label for="f-29">Όχι</label>
					</fieldset>
				</div>

				<div class="formelm">
                    <label class="">Οι σκάλες καθαρίστηκαν εφόσον είναι απαραίτητο;</label>
					<fieldset class="radio">
						<input type="radio" value="1" name="r-14" id="f-30"><label for="f-30">Ναι</label>
						<input type="radio" value="0" name="r-14" id="f-31"><label for="f-31">Όχι</label>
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
