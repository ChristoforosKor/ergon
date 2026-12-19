<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once 'isavestep.php';

 /**
  *  Class that save the state for  step 2.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class SaveStepState2 implements isavestep { 
    public static function saveStep(JTable $projectState, JRegistry $state, JTable $project= null)
    {
            $id = $projectState->id;
           
            $idNextStep = $projectState->idNextStep;
            $idProjectStepState = $projectState->idProjectStepState;
            $tmpComments = $projectState->stateComments;
           
             
          //  $oldIdProjectStepState = $projectState -> idProjectStepState;
          
            if ( $idNextStep === 9 ):
                $projectState -> idProjectStepState = 4;
                $projectState -> idNextStep = $idNextStep;
            else:
                $projectState -> idProjectStepState = ($idNextStep > 0 ? 3 : $idProjectStepState);
                $projectState -> idNextStep = $idNextStep ;
            endif;  
            $res = $projectState->store();
           
            if($project == null) {
                $project  = JTable::getInstance('projects','Table');
            }
            $project->load($projectState->idProject);            
            if(!$res) {
                $state->set('errors', $projectState->getErrors());
            }
            else{
                $projectState->load($id);                   
                $projectState->stateRecordedDate =  date('Y-m-d H:i:s');
                $project->load($projectState->idProject);  
                
                if ( $idProjectType == 10 ):
                    if( $idProjectStepState == 3 ):
                        $db = Joomla\CMS\Factory::getDbo();
                        $query = $db -> getQuery(true);
                        $query -> select('id') -> from('#__elg_ergon_projects_projectsstates ') -> where("idProject = " . $projectState->idProject . ' and idProjectStep = 110' );
                        $idExists =  $db -> setQuery( $query ) -> loadResult();
                        if ( $idExists == null ):
                            $projectState->idProjectStep =  110;    
                            $projectState->idProjectStepState = 1;
                            $projectState -> idProjectState = 3;
                        else:
                            $projectState -> idProjectState = 5;
                        endif;
                    else:
                        $projectState -> idProjectState = 5;
                    endif;
                elseif($idProjectStepState == 1 && $idNextStep > 0):
                   //    $projectState->stateComments .=  "\n" . $tmpComments;           
                    if ( $idNextStep === 5 ): // just inform                    
                        $projectState->idProjectState = 5;                       
                    elseif( $idNextStep === 9): // new for new meeting
                        $projectState -> idProjectState = 3;
                        $projectState -> idProjectStepState = 1;
                        $projectState -> idNextStep = 0;
                        $tmpComments = $projectState -> stateComments;
                    elseif ( $idNextStep === 10 ): // go to contract (power project type)
                        $projectState->idProjectStep =  7;    
                        $projectState->idProjectStepState = 1;
                        $projectState->idProjectState = 10;
                        $tmpComments = $projectState -> stateComments;
                   
                    else: // appointment on company or send proposal with any mean
                       
                        $projectState->idProjectStep =  47;    
                        $projectState->idProjectStepState = 1;
                        $projectState->idProjectState = 4;
                    endif;

                                    
                endif;   
                if($projectState -> idProjectState === 5):
                    $projectState->stateComments .= "\n" . $tmpComments;
                else:
                    $projectState->id = null;   
                    $projectState->stateComments = $tmpComments;
                endif;  
                $res = $projectState->store();
                if(!$res):
                 $state->set('errors', $projectState->getErrors());
                endif;
            }
           
    }   
    
}