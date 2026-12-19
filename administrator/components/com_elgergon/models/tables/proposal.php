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
            
class JTableProposal extends JTable {
    var $id = null;
    var $idProjectState = null;
    var $idProject = null;
    var $proposalFile = null;
    var $proposalSheet = null;
    var $proposalTitle = null;
    var $comments = null;
    var $idProposalType = null;
    var $idProposalRank = null;
    var $discount = null;
    var $installments = null;
    var $idProposalCategory = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_proposals', 'id', $db );
    } 
}