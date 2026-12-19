<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollerview.php';
 
 /**
  * elgergon controller that saves photos.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerTziros extends ItemControllerView{
     
    
    public function execute()
    {
        $this->basicData['idProjectType'] = $this->input->getInt('idProjectType', 0);
        $this->basicData['dateFrom'] = $this->input->getString('dateFrom', '');
        $this->basicData['dateTo'] = $this->input->getString('dateTo', '');
        parent::execute();        
    }       

}
