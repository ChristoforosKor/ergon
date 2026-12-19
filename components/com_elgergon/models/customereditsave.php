<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
 /**
  * Customer save model.
  * @package e-logism.ergon.
  * @subpackage site.models.
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelCustomerEditSave extends ModelSave
 { 
    function setState(JRegistry $state) {
       parent::setState($state);   
        $jtMun = JTable::getInstance("Municipalities",'Table');
     
        if(!is_numeric($this->tables['customers']->idMunicipality))
        {
           $values = array(
               array("municipality", $this->tables['customers']->idMunicipality, array('nogreekaccent', 'upper', 'trim', 'singlespaces')),
               array("idCounty", $this->tables['customers']->idCounty,array())
           );
           $idMunicipality= CommonUtils::insertNewValue($jtMun, $values );
           if($idMunicipality > 0)
           {
            $this->tables['customers']->idMunicipality = $idMunicipality;
           }
       }
       $res = $this->tables['customers']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['customers']->getErrors());
       }
       else
       {
           $state->set('id', $this->tables['customers']->id);
       }
    }
}