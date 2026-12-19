
<p>
    <?php echo '<h3>(', $this->data->afterSalesCustomer->id, ') ', $this->data->afterSalesCustomer->surname, ' ', $this->data->afterSalesCustomer->firstname, '</h3>'; ?>  
</p>
<p>
Σήμερα την <?php echo CommonUtils::getDateFormated(date('Y-m-d'), 'd/m/Y'); ?> στην Χαλκίδα οι υπογράφοντες το παρών πρωτόκολλο: <br />

<ol>
    <li>Κριμάτογλου Λάζαρος με αριθμό ταυτότητας ΑI 988073 ως κατασκευαστής, </li>
    <li><?php echo $this->data->afterSalesCustomer->surname, ' ', $this->data->afterSalesCustomer->firstname; ?> ως εργοδότης </li>
</ol>
προβήκαμε, ο μεν πρώτος στην παράδοση,  ο δε δεύτερος στην παραλαβή του παρακάτω συμφωνηθέντος έργου:

<?php foreach($this->data->afterSalesInfo as $info):
echo '<br />', $info->proposal;
endforeach; 
unset($info);
?>

<?php 
// foreach($this->data->afterSalesProtocol as $protocol): ?>
    <br />Αρ. πρωτοκόλλλου <?php echo str_replace('.odt', '', $this->data->afterSalesProtocol->proposalTitle); // $protocol->id; 
//endforeach;
// unset($protocol);
 ?>
<br />
<br />
Οι υπογράφοντες συνομολογούν ότι: <br />
Ο κατασκευαστής ενημέρωσε τον εργοδότη για τον τρόπο ασφαλούς χρήσης του έργου προκειμένου να αποφευχθούν καταστροφές, για τις απαιτήσεις συντήρησης και για τους όρους βάσει των οποίων καλύπτεται η εγγύηση υλικών και εργασίας. 
</p>


