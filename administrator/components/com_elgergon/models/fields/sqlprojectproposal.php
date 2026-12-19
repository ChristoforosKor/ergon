<?php

/*------------------------------------------------------------------------
# com_elgalocrm - e-logism aluminum salesmen joomla component
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/


JFormHelper::loadFieldClass('sql');

class JFormFieldSQLProjectProposal extends JFormFieldSQL {
   
    public $type = 'SQLProjectProposal';
        
        

    protected function getOptions() {
        
        $input = JFactory::getApplication()->input;
        $idProjectState = $input->getInt('idProjectState',0);
        $query ='select id as value, proposalTitle as idProposal from #__elg_ergon_projectstates_proposals 
                        where idProject in
                        (
                            select idProject from #__elg_ergon_projects_projectsstates  where id = ' . $idProjectState . '
                        )';
        //$query = str_replace('{projectstate}', " idProjectState = '" . $idProjectState . "'", $query);
        $this->query =  $query ;
        return  parent::getOptions();        
    }
}

?>
