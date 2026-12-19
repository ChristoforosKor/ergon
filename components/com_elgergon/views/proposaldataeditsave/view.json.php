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

class ElgErgonViewProposalDataEditSave extends JViewHtml 
{
     public function render () {
        $this -> discountData = $this -> data['discounts'];
        $this -> setLayout('jsondataoutput');
        return parent::render();
    }
}