<?php
/**
 * @author e-logism http://www.e-logism.gr
 **/

/**
 * JTable class for private messages header
 */
            
class JTablePM extends JTable {
    var $id = null;
    var $pm_type_id = null;
    var $subject = null;
    var $mime = null;
    var $user_id = null;
    var $send_date = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_pm', 'id', $db );
    } 
}
