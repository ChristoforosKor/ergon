<?php
/**
 * e-logism's ergon.
 * @copyright (C) 2013 - 2016, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemview.php';
 /**
  * Proposals list html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */
 
class elgergonViewProjectsSummary extends ItemView
{
    public function render() 
    {
       
        $this->projectHeadText = JText::_('COM_ELGERGON_PROJECT_PROPOSALS');
        $this -> summaryData = $this -> data['pSum'];
        $this -> formSummary = $this -> state -> get('forms')['summary'];       
        return parent::render();
    }    
}