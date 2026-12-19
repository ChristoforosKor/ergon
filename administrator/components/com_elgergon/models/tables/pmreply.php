<?php
/**
 * @author e-logism http://www.e-logism.gr
 **/
require_once JPATH_ADMINISTRATOR . '/components/com_elgergon/models/tables/elg.php';
/**
 * JTable class for private messages header
 */
            
class JTablePMReply extends JTableELG 
{
    var $message_id = null;
    var $reply_id = null;
    
    
    function __construct($db) {
        parent::__construct( '#__elg_pm_reply', ['message_id', 'reply_id'], $db );
    } 
}
