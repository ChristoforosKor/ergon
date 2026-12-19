<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 require_once JPATH_COMPONENT_SITE . '/models/modelsavestep2.php';
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Job deal save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelJobDealEditSave extends ModelSaveStep2 //ModelSave
 { 
    function setState(JRegistry $state) 
     {
        parent::setState($state);
        $jd = dataUtils::getJobDealIdsByProposalId($this ->getDb(), $this -> tables['jobdeal'] -> idProposal);
        $this -> tables['jobdeal'] -> id = $jd -> idDeal;
        $this -> tables['jobdeal'] -> idProject = $jd -> idProject;
        $this -> tables['jobdeal'] -> idProjectState = $jd -> idProjectsStates;
        
        if(!$this->tables['jobdeal']->store()):
           $state->set('errors', $this->tables['jobdeal']->getErrors());
        else: 
            $proposal = JTable::getInstance('Proposal');
            $proposal->load($this->tables['jobdeal']->idProposal);
            $proposal->isSelected = 1;
            $proposal->store();
            
            $state->set('id', $this->tables['jobdeal']->id);
            $state->set('idProjectState', $this->tables['jobdeal']->idProjectState);
            $state->set('idProject', $this->tables['jobdeal']->idProject);
            $dt = DateTime::createFromFormat('d /m /Y', $this->tables['projects_projectsstates']->stateDate);            
          
            $this->tables['projects_projectsstates']->stateDate = ($dt !== false ? $dt -> format('Y-m-d') : date('Y-m-d'));
            $this->tables['projects_projectsstates']->idProject = $this->tables['jobdeal']->idProject;
            $this->tables['projects_projectsstates']->id =  $this->tables['jobdeal']->idProjectState;
            if($this->tables['jobdeal']->isNotSuccess):
                 $this->tables['projects_projectsstates']->idProjectState = 11;
            else:           
                $this->tables['projects_projectsstates']->idProjectState = 10;                  
            endif;
            $project = JTable::getInstance('Projects','Table');
            $project->load($this->tables['jobdeal']->idProject);
            $this->saveStep(7, $this->tables['projects_projectsstates'], $state, $project);
        endif;
        parent::setState($state);
    }
 }