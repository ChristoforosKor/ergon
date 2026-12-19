<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for project notifications
 *
 * @author e-logism
 */
            
class JTableNotification extends JTable {
    var $id = null;
    var $idNotificationType = null;
    var $isComplete = null;
    var $startDate = null;
    var $endDate = null;
    var $lastDate = null;
    var $idProjectProjectState = null;
    var $idUserCompleted = null;
    var $messageBody = null;
    var $notificationLink = null;
    
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_notification', 'id', $db );
    } 
}

?>
