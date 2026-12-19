<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/models/fiximages.php';
 
 /**
  * elgergon controller that saves call's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage site
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerFixImages extends JControllerBase
{
    public function execute()
    {
        
        $sendedData = ['idProject' => $this -> input -> getInt('idProject', 0)];
        if ( $sendedData['idProject'] > 0 ):
            $model = new ElgergonModelFixImages();
            $model -> set( new JRegistry( $this -> input ->getArray()  ) );
            echo 'ok';
        endif;
        echo 'no idProject';
        
    }
}
