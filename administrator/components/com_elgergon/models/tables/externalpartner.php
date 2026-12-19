<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for external partners
 *
 * @author e-logism
 */
            
class JTableExternalPartner extends JTable {
    var $id = null;
    var $externalPartner = null;
    var $idPartnerType = null;
    var $ordering = null;
    var $telephone = null;
    var $email = null;
    var $payday = null;
    var $overdue = null;
    var $insurance = null;
   
    

    
    function __construct($db) {
        $this->ordering = 1;
        parent::__construct( '#__elg_ergon_externalpartners', 'id', $db );
    } 
}

?>
