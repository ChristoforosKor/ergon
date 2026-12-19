<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  
 
  // require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';

class ElgErgonViewProposalSystemAdmin extends JViewHtml
{
   
    public function render () 
    {
      
        $this -> systems = $this -> model -> getState() -> get('data')['systems'];
        $this -> formSystems = JForm::getInstance('proposalsystemadmin', Utils::getDefaultFormPath() .'/proposalsystemadmin.xml');
         return parent::render();
    }   
    
}