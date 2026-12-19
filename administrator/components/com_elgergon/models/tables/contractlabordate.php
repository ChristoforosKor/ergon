<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for propsals data
 *
 * @author e-logism
 */
            
class JTableContractLaborDate extends JTable {
    var $id = null;
    var $idContract = null;
    var $supportLaborDate = null;
    var $idSupportLabor = null;
    var $isComplete = null;
    
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_contract_labordate', 'id', $db );
    } 
}

?>
