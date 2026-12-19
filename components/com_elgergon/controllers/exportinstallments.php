<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollerview.php';

 /**
  * elgergon controller that saves customers's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  *
  */
class ElgergonControllerExportInstallments extends ItemControllerView
 {
    public function execute()
    {
        $this -> basicData['idset'] = $this -> input -> getInt('idset', 0);
        $this -> basicData['fatherName'] = $this -> input -> getString('fatherName', 0);
        $this -> basicData['fullTextCost'] = $this -> input -> getString('fullTextCost', 0);
        $this -> basicData['zip'] = $this -> input -> getString('zip', 0);
        parent::execute();
        $this -> model -> getState();
    }  
 }