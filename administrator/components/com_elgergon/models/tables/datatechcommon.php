<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
require_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/datatechnician.php';
/**
 * JTable class for gutter data
 *
 * @author e-logism
 */
            
class JTableDataTechCommon extends JTableDataTechnician {
    var $id = null;
    var $idProjectState = null;
    var $technicianComments = null;
    var $language = null;
    var $idAppointmentType = null;
    var $appointmentDate =  null;
    var $appointmentDateTo = null;
    var $sendMail = null; 
    var $sendFax = null; 
    var $sendAddress = null; 
    var $idNextStep = null;

   
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_techcommon', 'id', $db );
    } 
}