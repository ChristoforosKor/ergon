<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Thermal doma edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelMeasurementsEdit extends JModelDatabase{ 
       
    function getState() {
        $data = new stdClass();
        $form = array();
        $db = $this->getDb();
        $query= $db->getQuery(true);
        $state = parent::getState();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $idProjectState = $state->get('idProjectState');
        
        
        switch($data->projectHead->idProjectType)
        {
            case 1: $instanceName = 'measureThermaDoma';
                break;
            case 7: $instanceName = 'floorelevation';
                break;
            case 9:
            case 6: $instanceName = 'measureDryAsphaltic';
                break;
            
        }
        if($data->projectHead->idProjectType == 1)
        {
            
        }
        elseif($data->projectHead->idProjectType == 6 || $data->projectHead->idProjectType == 9)
        {
            
        }
        $form['measurements'] = JForm::getInstance($instanceName, Utils::getDefaultFormPath() .'/hyspometry.xml');
        $form['measurements']->setValue('idProjectState', null, $idProjectState);       
        
        if( $idProjectState > 0 ) {
            //$table2 = JTable::getInstance('projectsstates','Table');
            //$table2->load($idProjectState);
            //$data->projectState = $table2;
            //$form['projectstate']->bind($table2);
            $dataHypsometries = DataUtils::getHypsometries($db, $idProjectState);
            $lType = "";
            foreach($dataHypsometries as $item)
            {
                if($item->idHypsometryType != $lType)
                {
                    $lType = $item->idHypsometryType;
                    if($lType != "")
                    {
                      utils::getHypsometriesNL($item->hypsometries, $item->equations, $item->idHypsometryType, $form['measurements']);
                    }
                }
            }
            unset($item);
        }
       
      //  $data->idNextStep = dataUtils::getIdNextStep($db, $query, $idProjectState);
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
    
    
}
?>