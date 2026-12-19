<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Phone call import results view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewImportStepPhotos extends JViewHtml
{
    public function render () {
        
        $data = $this->model->getState()->get('matched');
        echo json_encode($data);
        
    }
    
    
    
}
 ?>