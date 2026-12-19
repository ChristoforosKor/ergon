<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for customers data
 *
 * @author e-logism
 */
            
class TableCustomers extends JTable {
    var $id = null;
    var $idUser = null;
    var $idCounty = null;
    var $idCommunicationTool = null;
    var $idInformationTool = null;
    var $idMunicipality = null;
    var $firstname = null;
    var $surname = null;
    var $idProfession = null;
    var $city = null;
    var $address = null;
    var $telephone = null;
    var $mobile = null;
    var $email = null;
    var $dateCreated = null;
    var $IDNo = null;
    var $vatNo = null;
    var $taxOffice = null;
    var $authorityOfID = null;   
    var $discreteTitle = null;   
    var $zipCode = null;
    var $fatherName = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_customers', 'id', $db );
        if(!is_numeric($this->id)) $this->dateCreated = date('Y-m-d H:i:s');       
    } 
}
