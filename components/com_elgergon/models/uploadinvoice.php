<?php

defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Upload invoice model.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
 class ElgergonModelUploadInvoice extends JModelDatabase
{ 
       
    
    function getState() {
        $state = parent::getState();
        $forms = ['invoice' => $this ->getInvoiceFormWithData( $this -> getData( $this -> getDb(),  $state -> get('id') ), $state -> get('id') ) ];   
        $state -> set('forms', $forms);
        return $state;
    }
    
    
    private function getData($db, $idProject)
    {
        $db -> setQuery ("select i.id, ic.connection_id, i.invoice_type_id, i.invoice_file  from #__elg_deal_invoice i inner join #__elg_deal_invoice_connection ic on i.id = ic.invoice_id and ic.connection_id = $idProject ") -> loadObject();
    }
    
    private function getInvoiceFormWithData($data, $idProject)
    {
        $form = JForm::getInstance('invoice', Utils::getDefaultFormPath() .'/invoice.xml');
        $form -> bind($data);
        $form -> setValue ('invoiceFile', null, null);
        $form -> setValue ('connection_id', null, $idProject);
        return $form;
    }   
}