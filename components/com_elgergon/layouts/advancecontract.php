<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 /**
  * Data gutter layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
 <?php 
                        
    $tbs = new clsTinyButStrong;
    $tbs->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/advancecontract_tmpl.html');
    //$tbs->Render = TBS_NOTHING;

    $tbs->MergeField("paytypeintro", JText::_('COM_ELGERGON_PAYMENT_RECEIPT_INTRO_PAYTYPE_' . $this->data->set2->idPaymentType));
    $tbs->MergeField("payoptionlabel", JText::_('COM_ELGERGON_PAYMENT_OPTION_LABEL_' . $this->data->set2->idPaymentOption));
    $tbs->MergeField("expiredate", ($this->data->set2->idPaymentOption == 3 ? CommonUtils::getDateFormated($this->data->set2->expireDate) : ''));
    if( $this->data->set2->idPaymentOption == 2) 
    {
      $payattribute = $this->data->set2->paymentAttribute ;
      $atributestyle = ' class="unstyled" ';
    }
    else 
    {
        $payattribute = '';
        $atributestyle = ' style="display:none" ';
    }
    $tbs->MergeField("payattribute", $payattribute);
    $tbs->MergeField("atributestyle", $atributestyle);
    $tbs->MergeField("paydate", CommonUtils::getDateFormated($this->data->set2->paymentDate));
    $tbs->MergeField("paytype", $this->data->set2->paymentType);
    $tbs->MergeField("payamount", number_format($this->data->set2->amount, 2, ",", "."));
    $html = $tbs->Source;
    $tbs->Show(TBS_OUTPUT);
//    require JPATH_COMPONENT_SITE . '/libraries/mpdf/mpdf.php';
//    $mpdf=new mPDF('utf-8','A4');
//    $mpdf->WriteHTML($html);
//    $mpdf->Output();
//    exit;
?>
<?php  /*
<div class="elg contract">
	<div class="page-header">
		<h1><img src="media/com_elgergon/images/logo-442x60.png" alt=""></h1>
	</div>
	
	<h2 class="title">Τρόποι πληρωμής</h2>
	
	<p>Η εξόφληση του ποσού θα πραγματοποιηθεί ως εξής:</p>
	<ul>
		<li><strong>40%</strong> προκαταβολή</li>
		<li><strong>50%</strong> κατά τη διάρκεια εκτέλεσης των εργασιών (αστάρωμα της επιφάνειας με το ειδικό αστάρι)</li>
		<li><strong>10%</strong> με την παράδοση</li>
	</ul>
	<p>Η οικονομετεχνική μελέτη ισχύει για 30 μέρες.</p>
	<p>Το παρόν επέχει θέση ιδιωτικού συμφωνητικού εφόσον υπογραφεί από τον πελάτη.</p>

	<hr>
	
        <p><?php echo JText::_('COM_ELGERGON_PAYMENT_RECEIPT_INTRO_PAYTYPE_' . $this->data->set2->idPaymentType); ?>:</p>
	<ul>
		<li>
                    <p><strong><?php echo JText::_('COM_ELGERGON_PAYMENT_OPTION_LABEL_' . $this->data->set2->idPaymentOption) . ($this->data->set2->idPaymentOption == 3 ? CommonUtils::getDateFormated($this->data->set2->expireDate) : '') ?></strong></p>
                    <?php if( $this->data->set2->idPaymentOption == 2) :?>
                        <ul class="unstyled">
                            <li>
                                <p><?php echo $this->data->set2->paymentAttribute; ?></p>
                            </li>
			</ul>
                    <?php endif; ?>
                    <p class="alert alert-info">Σήμερα <strong><?php echo CommonUtils::getDateFormated($this->data->set2->paymentDate); ?></strong> λάβαμε <?php echo $this->data->set2->paymentType; ?> <strong><?php echo number_format($this->data->set2->amount, 2, ",", "."); ?></strong> €</p>
		</li>
		
		
	</ul>

	<hr>
	
	<p>Αποδέχομαι το παρών </p>
	
	<div class="row signature">
		<div class="span3">
			<p class="hint">(Ονοματεπώνυμο πελάτη)</p>
		</div>
		<div class="span3">
			<p class="hint">(Υπογραφή πελάτη)</p>
		</div>
	</div>

        <p class="pull-right">Χαλκίδα, <strong><?php echo CommonUtils::getDateFormated($this->data->set2->paymentDate);?></strong></p>

	<div class="footer">
		<div>
			<p style="font-size: smaller;line-height: 1.2">
                            <strong>ΜΟΝΩΣΕΙΣ - CARBOBETON - ΥΔΡΟΡΟΕΣ - ΒΙΟΜΗΧΑΝΙΚΑ & ΣΤΑΜΠΩΤΑ ΔΑΠΕΔΑ<br />
                            ΘΕΡΜΟΓΡΑΦΙΚΟΙ ΕΛΕΓΧΟΙ - ΘΕΡΜΟΠΡΟΣΩΨΕΙΣ</strong> <br />
                            Ορέστη Μακρή  16, Χαλκίδα, τηλ. 22210 79070- fax: 22210 60738 <br />
                            ΤΜΗΜΑ ΤΕΧΝΙΚΗΣ ΥΠΟΣΤΗΡΙΞΗΣ: 801.11.14500<br />
                            E-mail: monosis@krimatoglou.gr www.krimatoglou.gr
                        </p>
		</div>
		<div>
			<img src="media/com_elgergon/images/logo-81x60.png" alt="">
		</div>
	</div>
</div>
*/
?>