<?php
require_once JPATH_COMPONENT_ADMINISTRATOR .'/models/tables/elg.php';

/**
 * JTable class for propsals discount data
 *
 * @author e-logism
 */
            
class JTableProposalDiscount extends JTableELG {
    var $idProposal = null;
    var $idMaterial = null;
    var $discountPercent = null;
    var $discountPrice = null;
    
    
    function __construct($db) 
    {
        parent::__construct( '#__elg_deal_proposal_discount', ['idProposal', 'idMaterial'], $db );
    } 
}