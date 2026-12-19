<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemview.php';
 /**
  * Phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewProposalPayList extends ItemView
{
    public function render () 
    {
      
        $cnt = count($this->data->payments);
        $this -> idProjectState = $this->state->get('idProjectState', 0 );
        $idProject = $this->state->get('idProject',0);
        $this -> idProjectType = DataUtils::getProjectType(JFactory::getDbo(), $idProject);
        if(isset($this -> data -> files)):
            $this -> files = $this -> data -> files;
        endif;
        for($i = $cnt -1; $i >= 0; $i --)
        {
            if($this->data->payments[$i]['amount'] > 0)
            {
                $this->data->payments[$i]['action'] =   JText::_('COM_ELGERGON_PAYMENTS');
                $this->data->payments[$i]['link'] = "?option=com_elgergon&Itemid=116&lang=el&view=jobdeal&id=" . $this->data->payments[$i]['idJobDeal'] . "&idProjectState=$this->idProjectState&idProject=$idProject&idProposal=" . $this->data->payments[$i]['idProposal'] . "&idStep=7";
            }
            else
            {
                $this->data->payments[$i]['action'] = JText::_('COM_ELGERGON_ADVANCE');   
                $this->data->payments[$i]['link'] = "?option=com_elgergon&Itemid=116&lang=el&view=paymentedit&idProject=$idProject&idProjectState=$this->idProjectState&idProposal=" . $this->data->payments[$i]['idProposal'] . "&idStep=7&ret=2";
            }
            $this->data->payments[$i]['downloadlink'] = 'index.php?option=com_elgergon&controller=downloadproposal&id=' . $this->data->payments[$i]['idProposal'] . '&view=download';
            $this->data->payments[$i]['rest'] = $this->data->payments[$i]['totalAmount'] - $this->data->payments[$i]['amount'];
        }
         $this->dataProjectHead = $this->data->projectHead;
         
        return parent::render();
    }
}