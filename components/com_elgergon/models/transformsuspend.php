<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
defined('_JEXEC') or die('Restricted access');
require_once JPATH_COMPONENT_SITE . '/models/itransform.php';

/**
 * Phone Call model.
 * @package e-logism.joomla.ergon.site
 * @subpackage models
 * @author Christoforos J. Korifidis.
 * 
 */
class TransformSuspend implements ITransform {

    public function transform(JTable $stateData) {
        $tmpComments = $stateData->stateComments;
        $tmpDate = $stateData->stateDate;
        $stateData->stateComments = null;
        $stateData->stateDate = null;
        $stateData->idProjectStepState = 4;
        $stateData->store();

        $stateData->id = null;
        $stateData->idProjectStepState = 1;
        $stateData->stateRecordedDate = date('Y-m-d');
        $stateData->stateDate = CommonUtils::reformDateString($tmpDate, 'd/m/Y H:i', 'Y-m-d H:i');
        $stateData->stateComments = $tmpComments;

        $stateData->store();
    }

}

?>