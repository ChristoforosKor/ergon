<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class TransformReset
{ 
    public function transform($stateData)
    {
        $stateData->id = null;
        $stateData->idProjectStepState = 1;
        $stateData->stateRecordedDate = date ('Y-m-d');
        $stateData->stateDate = CommonUtils::reformDateString($stateData->stateDate, 'd/m/Y H:i', 'Y-m-d H:i'); 
        $stateData->store();
        
    }
}
?>