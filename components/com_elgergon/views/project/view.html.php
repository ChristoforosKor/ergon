<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 require_once JPATH_SITE . '/components/com_elgergon/libraries/joomla/views/itemvieweditable.php';
 require_once JPATH_SITE .  '/components/com_elgergon/libraries/tbs/tbs_class.php';
 require_once JPATH_COMPONENT . '/models/datautils.php';
 /**
  * Project Item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */
        
class elgergonViewproject extends ItemViewEditable
{
   
    public function render () {
        
        $this->dataProject = $this->data->dataProject;
        $this->dataProjectHead = $this->data->projectHead;
        $this->projectHeadText = JText::_('COM_ELGERGON_PROJECT');
        $this->financial = $this->data->financialData;
        $this->visithours = $this->data->visithours; 
        $this->cntVisit = count($this->visithours);
        $this->kefkod = '';
        $this->calls = $this->data->calls;
        foreach($this->data->kefkods as $kefkod)
        {
            $this->kefkod .= $kefkod['kefkod'];
        }
        
        $this->dataProjectState = $this->data->dataProjectState;
        $idProjectStep = $this->dataProjectState->idProjectStep;
        
        if($this->dataProjectState->idProjectStepState == 3 )
        {
            $nextStep = $idProjectStep + 1;
        }
        else
        {
            $nextStep = $idProjectStep;
        }
        $this->dataAppointments = $this->data->dataAppointments;
        $this->idProject = $this->dataProject->id;
        unset($this->linksUrls[0]);
     
       
        $this->buttonsTexts[0] = JText::_('COM_ELG_EDIT_PROJECT_DATA');
        // $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_LIST_PROJECTS');
        $this->colspans[1] = 5;
        $this->buttonsActions[1]="goToItemEdit1()";
        $this->buttonsTypes[1]="button";
        $this->buttonsTexts[1] = JText::_('COM_ELG_ADD');
        $this->linksUrls[1] ="";
        $this->linksTexts[1]="";
        $this->linksClasses[1] = "hide";
       
        if($nextStep < 4)
        {
            $script= "  function goToItemEdit1() {
                        location.href='" . $this->commonUrl . "&view=appointmentedit&idProject=" . $this->dataProject->id . "&idStep=" . $nextStep ."&idProjectState=" . $this->dataProjectState->idProjectState . "' ;
                    }";
        }
        else 
        {
            $script= "  function goToItemEdit1() {
                        location.href='" . $this->commonUrl . "&view=jobdeal&idProject=" . $this->dataProject->id . "&idStep=" . $nextStep ."&idProjectState=" . $this->dataProjectState->idProjectState . "' ;
                    }";
        }
        
        $this->colspans['calls'] = 4;
        $this->buttonsActions['calls']="goToItemEditCall()";
        $this->buttonsTypes['calls']="button";
        $this->buttonsTexts['calls'] = JText::_('COM_ELG_ADD');
        $this->linksUrls['calls'] ="";
        $this->linksTexts['calls']="";
        $this->linksClasses['calls'] = "hide";
        $script .= "  function goToItemEditCall() {
                        location.href='" . $this->commonUrl . "&view=calledit&id=0&idProject=" . $this->dataProject->id . "';
                    }";
        $doc = JFactory::getDocument();
        $doc->addScriptDeclaration($script);
        return parent::render();
    }
    
    protected function getAction($idProjectStep, $idProjectState, $idProjectStepState, $data)
    {
        $action = '';
        $actionLabel = array(JText::_('COM_ELGERGON_COMMENTS_PHONES'));
        $actionUrl= array($this->commonUrl . '&view=appointment&idProjectState=' . $idProjectState . '&idStep='. $idProjectStep );

        if($idProjectStep == 1)
        {    
            if($idProjectStepState !=3 && $idProjectStepState != 4  && $idProjectStepState != 5)
            {
               $actionUrl[0] = $this->commonUrl . '&view=appointmentedit&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep . '&in=1';
               $actionUrl[1] = $this->commonUrl . '&view=appointment&idProjectState=' . $idProjectState;
                if ( $this -> dataProject -> idProjectType ==  10 )
               {
                   $actionLabel[0] = 'Αναμονή Επικοινωνίας';
               }
               else
               {
                    $actionLabel[0] = JText::_('COM_ELGERGON_ARRANGE_APPOINTMENT_TECHNICIAN');
               }
               $actionLabel[1] =  JText::_('COM_ELGERGON_COMMENTS_PHONES');
            }
            else 
            {
                $actionUrl[0] = $this->commonUrl . '&view=appointment&idProjectState=' . $idProjectState;
                $actionLabel[0] = JText::_('COM_ELGERGON_COMMENTS_PHONES');
            }
            $action = $this->makeAction($actionLabel, $actionUrl);

        }       
        elseif( $idProjectStep == 110 ) {
             $actionUrl[0] = $this->commonUrl . '&view=filelist&idProjectState=' . $idProjectState;
             $actionLabel[0] = 'Δημιουργία Αρχείων';
             $actionUrl[1] = $this->commonUrl . '&view=appointment&idProjectState=' . $idProjectState;
             $actionLabel[1] = JText::_('COM_ELGERGON_COMMENTS_PHONES');
             $action = $this->makeAction($actionLabel, $actionUrl);
        }
        elseif($idProjectStep == 2)
        {
            
            if($idProjectStepState == 5 )
            {
                $actionLabel[0] = JText::_('COM_ELGERGON_COMMENTS_PHONES');
                $actionUrl[0] = $this->commonUrl . '&view=appointment&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;
                $actionLabel[1] = JText::_('COM_ELG_RESET');
                $actionUrl[1] = $this->commonUrl . '&view=appointmentedit&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep . '&reset=1';
                

            }
            else
            {
                switch($this->dataProject->idProjectType)
                {
                 
                    
                     case 13:
                     case 1: $viewName = 'datathermaldoma';
                        break;
                     case 2: $viewName = 'datathermalface';
                        break;
                     case 4: $viewName = 'datadrybasement';
                        break;
                     case 5: $viewName = 'datagutter';
                        break;
                    case 9 :
                    case 6: $viewName = 'datadryasphaltic';
                        break;
                    case 7: $viewName = 'datafloorelevation';
                        break;
                    case 8: $viewName = 'datastamped';
                        break;
                     case 10: $viewName = 'dataeshop';
                        break;
                     case 12 : $viewName = 'datathermalcheck';
                         break;
                    case 14: $viewName = 'dataexistingproblem';
                        break;
                    case 15: $viewName = 'datavatodoma';
                        break;
                    case 16:
                        $viewName = 'datalamp';
                        break;
                    case 17:
                        $viewName = 'datapower';
                        break;
                     case 18:
                        $viewName = 'datanatgaz';
                        break;
                    case 19:
                        $viewName = 'datahotel';
                        break;
                    case 20:
                        $viewName = 'datawholesales';
                        break;
                    case 21:
                        $viewName = 'dataaluminium';
                        break;
                     case 22:
                        $viewName = 'dataznx';
                        break;
                     case 23:
                         $viewName ='datathermalpump';
                         break;
                }
            
                if($idProjectStepState != 3 && $idProjectStepState != 4 && $idProjectStepState != 5)
                {
                    if($this->dataProject->idProjectType == 14 && $idProjectStepState == 2) 
                    {
                        $actionLabel[0] = JText::_('COM_ELGERGON_COMMENTS_PHONES');
                        $actionUrl[0] = $this->commonUrl . '&view=appointment&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;  
                        $actionLabel[1] = JText::_('COM_ELGERGON_CREATE_NEW_PROJECT');
                        $actionUrl[1] = '?option=com_elgergon&Itemid=112&view=findbyphone&layout=findbyphone';
                    }
                    else 
                    {
                       
                        $actionLabel[0] = JText::_('COM_ELGERGON_COMMENTS_PHONES');
                        $actionUrl[0] = $this->commonUrl . '&view=appointment&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;  
                        $actionLabel[1] = JText::_('COM_ELGERGON_SUSPEND');
                        $actionUrl[1] = $this->commonUrl . '&view=appointmentedit&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;
                        $actionLabel[2] = JText::_('COM_ELGERGON_SUBMIT_DATA');
                        $actionUrl[2] = $this->commonUrl . '&view=' . $viewName . 'edit&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id;
                    }
                    
                }
                elseif($idProjectStepState == 3)
                {
                    $actionLabel[1] = JText::_('COM_ELGERGON_SHOW_TECHNICIAN_DATA');
                    $actionUrl[1] = $this->commonUrl . '&view=' . $viewName . '&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;
                }
            }
            $action = $this->makeAction($actionLabel, $actionUrl);
        }
        elseif($idProjectStep == 47 /**&&  && $idProjectStepState == 1 $idProjectStepState != 4 && $idProjectStepState != 5**/ ) //proposals
        {   
            $class = null;
            if($idProjectStepState == 1 || $idProjectStepState == 2) 
            {
                $class= "text-danger";
                $actionUrl[1] = $this->commonUrl . '&view=proposals&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;
                $actionLabel[1] = $data->projectStep;
            }
            elseif($idProjectStepState == 3)
            {

                $actionUrl[1] = $this->commonUrl . '&view=proposals&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;
                $actionLabel[1] = JText::_('COM_ELG_ERGON_PROPOSAL_EDIT');
                
            }
            $action = $this->makeAction($actionLabel, $actionUrl, $class);
        }
        elseif($idProjectStep == 4 )
        {
            if($idProjectStepState ==1)
            {
                $actionLabel[0] = JText::_('COM_ELGERGON_ARRANGE_APPOINTMENT');
                $actionUrl[0] =   $this->commonUrl . '&view=appointmentedit&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;
            }
            else
            {
                $actionUrl[0] =   $this->commonUrl . '&view=appointment&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;
            }
            
            $action = $this->makeAction($actionLabel, $actionUrl);
        }
        elseif($idProjectStep == 5 )
        {
            if($idProjectStepState ==1)
            {
                $actionLabel[1] = JText::_('COM_ELGERGON_COMLETED_PRESENTATION');
                $actionUrl[1] =   $this->commonUrl . '&view=appointmentedit&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep . '&in=1';
                $actionLabel[2] = JText::_('COM_ELGERGON_SUSPEND');
                $actionUrl[2] = $this->commonUrl . '&view=appointmentedit&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep . '&susp=1';
                
            }
            else
            {
            }
            $action = $this->makeAction($actionLabel, $actionUrl);
        }
        elseif($idProjectStep == 6 )
        {
            if($idProjectStepState ==1)
            {
                $actionLabel[1] = JText::_('COM_ELGERGON_SEND_COMPLETED');
                $actionUrl[1] =   $this->commonUrl . '&view=appointmentedit&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep . '&in=1';
            }
            $action = $this->makeAction($actionLabel, $actionUrl);
        }
        elseif ($idProjectStep == 7) 
        {
            if($idProjectStepState == 1 || $idProjectStepState == 2)
            {
                $actionLabel[1] = JText::_('COM_ELGERGON_EDIT_FINANCIAL_PROGRAM');
                $actionUrl[1] = $this->commonUrl . '&view=financialedit&idProject=' . $this->dataProject->id .'&idProjectState=' . $idProjectState. '&idStep=' . $idProjectStep;
                $actionLabel[2] = JText::_('COM_ELGERGON_MAKE_JOB_FAILED');
                $actionUrl[2] = $this->commonUrl . '&view=jobdealfailedit&model=jobdealedit&idProject=' . $this->dataProject->id .'&idProjectState=' . $idProjectState. '&idStep=' . $idProjectStep;  
                $actionLabel[3] = JText::_('COM_ELGERGON_MAKE_JOB_SUCCESS');
                $actionUrl[3] = $this->commonUrl . '&view=proposalpaylist&idProject=' . $this->dataProject->id .'&idProjectState=' . $idProjectState. '&idStep=' . $idProjectStep;
            }
            elseif($idProjectStepState == 3)
            {
                $actionLabel[1] = JText::_('COM_ELGERGON_PAYMENTS_UCASE');
                $actionUrl[1] = $this->commonUrl . '&view=proposalpaylist&idProject=' . $this->dataProject->id .'&idProjectState=' . $idProjectState. '&idStep=' . $idProjectStep; 
            }
            elseif($idProjectStepState == 5)
            {
                $actionLabel[1] = JText::_('COM_ELG_SHOW');
                $actionUrl[1] = $this->commonUrl . '&view=jobdeal&layout=jobdealfail&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;
            }
            $action = $this->makeAction($actionLabel, $actionUrl);         
        }
        elseif ($idProjectStep == 90)
        {
            $cnt = count($this->data->afterSalesData);
            if($cnt > 0)
            {
                $afterS = $this->data->afterSalesData;
                for($i = 0; $i < $cnt; $i ++)
                {
                    if($idProjectStepState == 1  )
                    {
                        $actionUrl[$i + 1] = $this->commonUrl . '&id=0&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep . '&view=' . $afterS[$i]->viewName.'edit';
                    }
                    else {
                        $actionUrl[$i + 1] = $this->commonUrl . '&id=' . $afterS[$i]->id . '&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep . '&view=' . $afterS[$i]->viewName;
                        
                    }
                     $actionLabel[$i + 1] = $afterS[$i]->afterSalesType;
                }
            }
            if($idProjectStepState != 1 ) 
            {
                $actionLabel[] = JText::_('COM_ELGERGON_WARRANTY_BOOK');
                $actionUrl[] = $this->commonUrl . '&view=contracts&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep . '&idProjectState=' . $idProjectState;
                $actionLabel[] = JText::_('COM_ELG_ERGON_DELIVERY_PROTOCOL_UPPER');
                $actionUrl[] = $this->commonUrl . '&view=protocols&idProject=' . $this->dataProject->id . '&idProjectState=' . $idProjectState . '&idStep=' . $idProjectStep ;

            }
            $action = $this->makeAction($actionLabel, $actionUrl);
        }
        elseif($idProjectStep == 9) 
        {
            switch ($idProjectStepState)
            {
                case 3:
                    $actionLabel = JText::_('COM_ELG_SHOW');
                    $view = 'implementation';
                    break;
                case 2:
                    $idNextStep = Utils::getNextImplementationStep($this->dataProject->idProjectType, 9);
                    $nl = $this->data->projectSteps->$idNextStep;
                    $view = 'implementation';
                    $actionLabel = JText::_('COM_ELGERGON_IMPLEMENTATION_CREATE_CREW');
                    break;
                default:
                    
                    $view = "implementationedit";
                    $actionLabel = JText::_('COM_ELGERGON_IMPLEMENTATION_SET_DATE_OF_LABOR');
            }
            $idNextStep = Utils::getNextImplementationStep($this->dataProject->idProjectType, 9);
            $nl = $this->data->projectSteps[$idNextStep];     
            $action = '<ul><li><a href="' . $this->commonUrl . '&view=' . $view . '&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id .  '&idStep=' . $idProjectStep . '" >' . $actionLabel .  '<br />(' . $nl->projectStep . ') </a></li></ul>';
        }
        
        elseif(array_key_exists ($idProjectStep, $this->data->projectsSteps))
        {
                $measureSteps = array(14, 20, 23, 26);
                $hasPhotos = in_array($idProjectState, $this->data->implementationPhotos);
                if($idProjectStepState == 3 || $idProjectStepState == 4 || $idProjectStepState == 5)
                {
                    $actionLabel[1] = JText::_('COM_ELGERGON_MATERIAL_SALLARIES');
                    $actionUrl[1] = $this->commonUrl . '&view=implementation&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep. '&ro=1&shp=1';
                    $actionLabel[2] = ($hasPhotos ? JText::_('COM_ELGERGON_PHOTOS_UCASE') : '<em class="text-error">' . JText::_('COM_ELGERGON_PHOTOS_UCASE') . '</span>');
                    $actionUrl[2] = $this->commonUrl . '&view=implementationphoto&idProjectState=' . $idProjectState . '&idProject=' .  $this->dataProject->id .'&idStep=' . $idProjectStep;

                    if(in_array($idProjectStep, $measureSteps))
                    {
                        $actionLabel[3] = JText::_('COM_ELGERGON_MEASUREMENTS') ;
                        $actionUrl[3] = $this->commonUrl . '&view=measurements&idProjectState=' . $idProjectState . '&idProject=' .  $this->dataProject->id .'&idStep=' . $idProjectStep;
                    }
                    $action = $this->makeAction($actionLabel, $actionUrl);
                }
                elseif($idProjectStepState == 2)
                {
                                            
                    $actionLabel[1] = JText::_('COM_ELGERGON_COMLETED');
                    $actionLabel[2] = JText::_('COM_ELGERGON_IMPLEMENTATION_REFORM') ;                    
                    
                    $actionUrl[1] = $this->commonUrl . '&view=implementationcompleted&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&shp=1&idStep=' . $idProjectStep;;
                    $actionUrl[2] = $this->commonUrl . '&view=implementation&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;;
                    $actionLabel[3] = ($hasPhotos ? JText::_('COM_ELGERGON_PHOTOS_UCASE') : '<span style="color:red">' . JText::_('COM_ELGERGON_PHOTOS_UCASE') . '</span>');
                    $actionUrl[3] = $this->commonUrl . '&view=implementationphoto&idProjectState=' . $idProjectState . '&idProject=' .  $this->dataProject->id .'&idStep=' . $idProjectStep;
					
                    if(in_array($idProjectStep, $measureSteps))
                    {
                        $actionLabel[4] = JText::_('COM_ELGERGON_MEASUREMENTS') ;
                        $actionUrl[4] = $this->commonUrl . '&view=measurements&idProjectState=' . $idProjectState . '&idProject=' .  $this->dataProject->id .'&idStep=' . $idProjectStep;
					
                    }
                    if($this->dataProject->idProjectType == 9):
                        $actionLabel[] = 'ΆΝΟΙΓΜΑ ΒΗΜΑΤΟΣ';
                        $actionUrl[] = $this->commonUrl . "&controller=opennewstep&Itemid=113&id=" . $this->dataProject->id . "&idProjectState= $idProjectState";
                    endif;
                    $action = $this->makeAction($actionLabel, $actionUrl);
                    
                }
                else
                {
                    $view = 'implementationedit';
                    $actionLabel[0] = JText::_('COM_ELGERGON_IMPLEMENTATION_SET_DATE_OF_LABOR');
                    $actionUrl[0] =  $this->commonUrl . '&view=' . $view . '&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep;
                    
                    $action = $this->makeAction($actionLabel, $actionUrl);
                    
                }
				                    
        }
        elseif($idProjectStep == 10) 
        {
            if($idProjectStepState == 3 || $idProjectStepState == 4 || $idProjectStepState == 5)
            {
                $actionLabel = JText::_('COM_ELG_SHOW');
            }
            else 
            {
                $actionLabel = JText::_('COM_ELGERGON_UPLOAD_FILES');
            }
            $action = '<a href="' . $this->commonUrl . '&view=sheets&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep . '" >' . $actionLabel . '</a>';
        }
        
        elseif($idProjectStep == 12) // pretimasia simvol
        {
            if($idProjectStepState == 1)
            {
                $actionLabel[0] = JText::_('COM_ELG_ERGON_PRINT_CONTRACT_TEMPLATE');
                $actionUrl[0] = $this->commonUrl . '&view=appointmentedit&idProject=' . $this->dataProject->id . '&idProjectState=' . $idProjectState . '&idStep=12';
               
                
            }
            else
            {
                $actionLabel[1] = JText::_('COM_ELG_ERGON_CONTRACT_EDIT');
                $actionUrl[1] = $this->commonUrl . '&idProjectState=' . $idProjectState . '&idProject=' . $this->dataProject->id . '&idStep=' . $idProjectStep . '&view=contracts';
                
            }           
            $action = $this->makeAction($actionLabel, $actionUrl);
        }
//        elseif($idProjectStep == 100 )
//        {
//            $action = '';
//        }
        else
        {
             $action = $this->makeAction($actionLabel, $actionUrl);
        }
       
        return $action;
    }
   
    private function makeAction($actionLabel, $actionUrl , $actionClass=null)
    {
//        if ( DataUtils::isEshopUser() ):
//            return '';
//        else:
            $action=  '<ul>';
            $cnt = count($actionLabel);
            for($i= $cnt -1; $i>=0; $i--)
            {
                $action .= '<li ' . ($actionClass != null ? ' class="' . $actionClass . '"' : '' ) . ' ><a href="' . $actionUrl[$i] . '" >' . $actionLabel[$i] . '</a></li>';
            }
            $action .= '</ul>';
            return $action;
//        endif;
    }
   
   protected function getIndicatorClass($data)
   {
     
       if($data->idProjectStepState == 5 || $data->idProjectState == 11)
        {
            $classAttr = ' class="muted" ';
        }
        elseif($data->idProjectStepState == 1 || $data->idProjectStepState == 2)
        {
            $classAttr = ' class="text-warning" ';
        }
        elseif($data->idProjectStepState == 3)
        {
            $classAttr = ' class="text-success" ';
        }
        elseif($data->idProjectStepState == 4 || $data->idProjectStepState == 5 )
        {
             $classAttr = ' class="muted" ';
             //$classAttr = ' class="show-warning" ';
        }
        else
        {
            $classAttr ='';
        }
        return $classAttr;
   }
   
   protected function getStepStateLabel($data)
   {
       $stepLabel = '';
       if($data->idProjectStepState == 6)
       {
           $stepLabel = $data->stepState;
       }
       else
       {
        switch($data->idProjectStep)
        {
            case 6 :
               if($data->idNextStep == 4 && $data->idProjectStepState != 3)
                {
                    $stepLabel = JText::_('COM_ELGERGON_SEND_OFFER_BY_MAILFAX');
                }
                else
                {
                    $stepLabel = $data->stepState;
                }
                break;
            case 7 :
                if($data->idProjectState == 11)
                {
                    $stepLabel = $data->projectState . '<br /><span class="text-info">' . $this->financial->financialProgram . '</span>' ; 
                }
                else
                {
                    $stepLabel = $data->projectState . '<br /><span class="text-info">' . $this->financial->financialProgram . ' <em>' . $this->financial->financialProgramState . '</em></span>'; 
                }   
                
             break;
            default :
                $stepLabel = $data->stepState;
        }
       }
       return $stepLabel;
   }
   
   protected function getStopLabel($stateData)
   {
        $label = '';
        $idProjectState = $stateData->idProjectState;
        $idProjectStepState = $stateData->idProjectStepState;
        if($idProjectStepState == 5)
        {
            $label = JText::_('COM_ELGERGON_STATE_IS_NOT_CUSTOMER_REALLY_INTEREST');
        }
        elseif($idProjectState == 5)
        {
            $label = JText::_('COM_ELGERGON_JUST_INFORM');
        }
        elseif($idProjectState == 11)
        {
            $label = JText::_('COM_ELGERGON_FAIL');
        }         
       return $label;
   }
   
   
    protected function getCheckedVisit($checkValue, $data) 
        {
           
            for ($i = $this->cntVisit-1; $i >=0; $i--)
            {
                if (in_array($checkValue, $data[$i]))
                {
                    return ' checked="checked" ';
                }
           }
           return "";
        }
}