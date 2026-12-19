<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelMaterials extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data= new stdClass();
        $db = $this->getDb();
        $filters = DataUtils::getFiltersData();
        $data->set1 = DataUtils::materialsSum($db, $filters);
//        $data->set2 = DataUtils::materialsQuantitesSum($db, $filtersQuantities);
        $form['filters'] = JForm::getInstance('materials', Utils::getDefaultFormPath() .'/filters.xml');
        $form['filters']->setValue('idMaterial', null, $filters->idMaterial);
        $form['filters']->setValue('idProjectType', null, $filters->idProjectType);
        $state->set('forms', $form);
        $state->set('data', $data);
        return $state;
    }
}
?>