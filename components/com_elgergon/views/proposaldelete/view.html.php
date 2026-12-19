<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewdelete.php';
 /**
  * Delete photo html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewProposalDelete extends ItemViewDelete
{
    public function render () {
        $this->deleteMessage .= ' ' . JText::_('COM_ELGERGON_OF_PROPOSAL_SEEN');
        if ( isset( $this -> queryVars['ret'] ) )
        {
            if ( $this -> queryVars['ret'] === 'filelist'  )
            {
                $this -> deleteFormAction = $this->commonUrl .'&controller=proposaldelete&id=' . $this->basicData['id'] .'&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '&retView=filelist' ;
                $this -> cancelDeleteFormAction = $this->commonUrl . '&view=filelist&idProjectState=' . $this->basicData['idProjectState'];
            }
        }
        else
        {
            $this -> deleteFormAction = $this->commonUrl .'&controller=proposaldelete&id=' . $this->basicData['id'] .'&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] ;
            $this -> cancelDeleteFormAction = $this->commonUrl . '&view=proposals&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
        }
        $this -> setLayout('deleteitem');
        $script = '';
        $this->data = $this->data->data;
        $this->basePath = JUri::base();
        JFactory::getDocument()->addScriptDeclaration($script);
        return parent::render();
       
    }
    
    
}
 ?>