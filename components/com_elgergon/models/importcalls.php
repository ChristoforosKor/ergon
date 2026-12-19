<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Models that inserts uploded call data into the database.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgergonModelImportCalls extends JModelDatabase{ 
    function getState() {
        JLog::addLogger(array());
        $folderPath = JPATH_SITE . '/images/elgergon/uploaded/calldata/';
        $files = scandir($folderPath);
        $data = DataUtils::getNullImportCalls();
       
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);
        $db->setQuery($query);
      
        $row = 0;
        $dto =  new DateTime('now', new DateTimeZone('Europe/Athens'));
        $fileTimeStamp = 0;
        foreach($files as $file) 
        {
            if ($file === ".." || $file === "." || is_dir($folderPath . $file)) {
                continue;
            }
            $badRows = 0;
            $handle = fopen($folderPath . $file, "r");
            if ($handle !== false) {
                $row =0;
                $fileTimeStamp = $dto->getTimestamp();
                while (($line = fgets($handle)) !== false) {
                    $query->clear();
                    $query->insert("#__elg_ergon_calls_import")
                    ->columns("callNumber, callDate, callType, callDuration, fileTimeStamp");
                    $values = array();
                    $row ++;
                    $values[] = $line;
                    $query->values($line . ', ' . $fileTimeStamp);
                    try
                    {
                        $db->execute();
                    }
                    catch(Exception $e)
                    {
                        JLog::add('file: ' . $file . ' ' . $e->getCode() . ': ' . $e->getMessage(), JLog::ERROR, 'callsync');
                        $badRows ++;
                    }
                    $query->clear('values');
                }
                fclose($handle);
                $query->clear();
                $query->setQuery ('delete i
                    from #__elg_ergon_calls_import i
                    inner join #__elg_ergon_projectstates_calls c on i.callNumber = c.callNumber
                    and i.callDate = c.callDate
                    and i.callDuration = c.callDuration
                    and i.callType = c.callType');
                $db->execute();
                
//                $query->clear();
//                $query->setQuery ('select count(*) from #__elg_ergon_calls_import');
//                $db->setQuery($query);
//                
//              echo  '*', $db->loadResult();
                
                
                
                $query->clear();               
                $query->setQuery("insert into #__elg_ergon_projectstates_calls
                (idCustomer, callNumber, callDate, callDuration, callType)
                select distinct p.idCustomer, ci.callNumber, ci.callDate, ci.callDuration, ci.callType
                from #__elg_ergon_projects p 
                inner join #__elg_ergon_customers c on c.id = p.idCustomer
                inner join #__elg_ergon_calls_import ci on (ci.callNumber = c.telephone or ci.callNumber = c.mobile )  
                and ci.fileTimeStamp = $fileTimeStamp");

                $db->setQuery($query);                
                $db->execute();
                rename($folderPath . $file, $folderPath . 'imported/' . $file); 
                $query->clear();                    
                $query->delete('#__elg_ergon_calls_import')->where("fileTimeStamp=$fileTimeStamp");
                $db->execute();
                    
            }                
        }
        unset ($file);  
        $state= new JRegistry();
        $state->set('data', $data);
      
        return $state;
    }
}