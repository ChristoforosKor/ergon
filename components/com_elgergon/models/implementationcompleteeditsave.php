<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
defined('_JEXEC') or die('Restricted access');


require 'modelsavestep.php';

/**
 * Job deal save model.
 * @package e-logism.joomla.ergon.site
 * @subpackage models
 * @author Christoforos J. Korifidis.
 * 
 */
class ElgergonModelImplementationCompleteEditSave extends ModelSaveStep  {

    function setState(JRegistry $state) {
        parent::setState($state);
        $idImplementation = $this->data->implementationmaterial->idImplementation;
        $idProject = $this->data->projectsstates->idProject;
       
        $cnt = count($this->data->implementationmaterial->returnmaterial);

        for ($i = 0; $i < $cnt; $i ++) {
            if ($this->data->implementationmaterial->returnmaterial[$i] != 0) {

                $this->tables['implementationmaterial']->id = null;
                $this->tables['implementationmaterial']->idMaterial = $this->data->implementationmaterial->returnmaterialid[$i];
                $this->tables['implementationmaterial']->quantity = abs($this->data->implementationmaterial->returnmaterial[$i]) * -1;
                $this->tables['implementationmaterial']->unitPrice = $this->data->implementationmaterial->returnmaterialunitprice[$i];
                $this->tables['implementationmaterial']->cost = $this->tables['implementationmaterial']->quantity * $this->tables['implementationmaterial']->unitPrice;
                $this->tables['implementationmaterial']->idPacket = -1;
                $this->tables['implementationmaterial']->store();
            }
        }


        $this->tables['projectsstates']->id = $this->data->projectsstates->idProjectState;
        $this->tables['projectsstates']->idProject = $idProject;
        $this->tables['projectsstates']->idProjectStepState = 3;
        $this->tables['projectsstates']->idProjectState = 12;
        $res = $this->tables['projectsstates']->store();
        if (!$res) {
            $state->set('errors', $this->tables['implementationmaterial']->getErrors());
        } else {
            $this->tables['projectsstates']->load();
            $this->tables['projectsstates']->id = null;
            $this->tables['projectsstates']->idProjectStepState = 1;
            $this->tables['projectsstates']->stateComments = '';
            if ($idImplementation > 0) {
                $db = $this->getDb();
                $query = $db->getQuery(true);
                $query->delete('#__elg_ergon_projectstates_implementation_personnel')->where('idImplementation = ' . $idImplementation);
                $db->setQuery($query);
                $db->execute();
                $query->clear();
                $cnt = count($this->data->implementationpersonnel->idPersonnel);
                for ($i = $cnt - 1; $i >= 0; $i --) {
                    if ($this->data->implementationpersonnel->payday[$i] != '') {
                        $this->tables['implementationpersonnel']->id = null;
                        $this->tables['implementationpersonnel']->idImplementation = $idImplementation;
                        $this->tables['implementationpersonnel']->idPersonnel = $this->data->implementationpersonnel->idPersonnel[$i];
                        $this->tables['implementationpersonnel']->payday = $this->data->implementationpersonnel->payday[$i];
                        $this->tables['implementationpersonnel']->overdue = $this->data->implementationpersonnel->overdue[$i];

                        $this->tables['implementationpersonnel']->store();
                    }
                }
            }
            if ($this->data->implementationmaterial->isComplete == 1) {

                $db = $this->getDb();
                $query = $db->getQuery(true);
                $query->select("id")->from("#__elg_ergon_projects_projectsstates ps")->where("ps.idProject=" . $idProject . ' and idProjectStep = 90'); //check to see if after sales olready there (fro sintirisi taratsas)
                $db->setQuery($query);
                $idAfterSalesExisting = $db->loadResult();
                if ($idAfterSalesExisting == ''):
                    //$projectData = $db->loadObject();
                   if (!in_array(DataUtils::getProjectType( $this -> getDb(), $idProject ), [16, 17]) ):
                        $isOnFinalStep = DataUtils::isImplementationOnLastStep($db, $idProject);
                    else:
                        /* 
                         * Nea prossegisi sta 2 auta porject types. 
                         * Den yparxei teliko vima. To afino apla na perasei sto epomeno vima to opoio einai kai to vima ton simvolaion. 
                         * Nomizo auti i proseggisi einai kaliteri. Να την εφαρμόσω και στα υπόλοιπα έργα.
                         * / 
                         */
                        $isOnFinalStep = false; 
                    endif;
                    if ($isOnFinalStep):
                        $this->tables['projectsstates']->idProjectState = 13;
                        $this->tables['projectsstates']->idProjectStep = 90; //12;
                        $query = $db->getQuery(true);
                    else:
                        $db = $this->getDb();
                        $query = $db->getQuery(true);
                        $query->select("idProjectType, idProjectStep")->from("#__elg_ergon_projects")->innerJoin("#__elg_ergon_projects_projectsstates ps")->where("ps.id=" . $this->data->projectsstates->idProjectState);
                        $db->setQuery($query);
                        $projectData = $db->loadObject();
                        $this->tables['projectsstates']->idProjectStep = Utils::getNextImplementationStep($projectData->idProjectType, $projectData->idProjectStep);
                    endif;
                endif;
            }
            $res = $this->tables['projectsstates']->store();
            if (!$res) {
                $state->set('errors', $this->tables['implementationmaterial']->getErrors());
            }
        }
        parent::setState($state);
    }

}
