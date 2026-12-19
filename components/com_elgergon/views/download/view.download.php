<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/php/phputils.php';
 /**
  * Customer Item and and associated projects list html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class ElgErgonViewDownload extends JViewBase
{
    public function render () 
    {
        $state = $this->model->getState();
        $data= $state->get('data');
      
        if(isset($data->origin))
        {
            
            
            switch($data->origin)
            {
                case 'protocol':
                    $fileName = $data->protocol->protocolFile;
                    break;
                case 'contract' :
                    $contract0 =  substr($data->data->contractFile, strpos($data->data->contractFile, "/") + 1);
                    if($state->get('type') ==='contract')
                    {
                        $fileName = '/images/elgergon/contracts/' . $data->data->contractFile;                                              
                    }
                    else 
                    {
                        $fileName = '/images/elgergon/contracts/' . $data->data->warrantyFile;
                    }
                    break;
                default :
                    $fileName = 'images/elgergon/docs/' . $data -> fileName;
            }
        }
        else
        {
            $fileData = $data->data;
            if($fileData->id === 0)
            {
                echo "No valid file";
            }
            elseif ( isset( $fileData -> proposalFile ) )
            {
                $fileName = $fileData->proposalFile;
            }
            else
            {
                $fileName = $fileData -> fileName;
            }
        }
        
	$fileName = $this -> normalize($fileName);
//        echo $fileName;
//        exit;
        if(!file_exists(JPATH_SITE . '/' . $fileName)):
            $fileName =  '/images/elgergon/contracts/' . $contract0;// JPATH_SITE . '/' .substr ( $fileName, strpos($fileName, "/") + 1);
        endif;
      
        if(isset($fileName)):
          
            PHPUtils::downloadFile(JPATH_SITE, $fileName);
        endif;
    }
    
    /**
     * This methos exists because many paths are relatives while others are absolute
     * @param String $fileName
     */
    private function normalize($fileName) 
    {
        return str_replace(JPATH_SITE, '', $fileName);
    }
}