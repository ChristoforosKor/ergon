<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for applications data
 *
 * @author e-logism
 */
            
class TableProjects extends JTable {
    var $id = null;
    var $idUserCreated = null;
    var $idProjectCounty = null;
    var $idCustomer = null;
    var $idProjectType = null;
    var $idBank = null;
    var $idFinancialProgram = null;
    var $idEnergyInspector = null;
    var $idCustomerInterest = null;
    var $idMunicipalityProject = null;
    var $projectAddress = null;
    var $idBankContact = null;
    var $idProjectMechanic = null;
    var $idProjectBuilder = null;
    var $idProjectPlateMan = null;
    var $idProjectTileRoofMan = null;
    var $idSalesMan = null;
    var $dateCreated = null;
    function __construct($db) 
    {
        parent::__construct( '#__elg_ergon_projects', 'id', $db );
        if(!is_numeric($this->id)) $this->dateCreated = date('Y-m-d H:i:s');
    }
}
