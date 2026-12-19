<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemview.php';
 /**
  * View for precalculating proposalas costs.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewProposalSystemAdminSave extends ItemView
{
     public function render () {
       
        $this -> setLayout('jsondataoutput');
        $this -> data = $this -> state -> get('data');
        return parent::render();
    }
}