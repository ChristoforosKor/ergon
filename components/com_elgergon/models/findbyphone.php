<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    use Joomla\CMS\Factory;
   require 'datautils.php';
 /**
  * Find customer by phone model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgergonModelFindByPhone extends JModelDatabase{
     function getState() {
        $dataUtils = new DataUtils();
        $state = parent::getState();

        $forms = array();
        $filterForm = JForm::getInstance('findbyphone', Utils::getDefaultFormPath() .'/filters.xml');
        $JFormFieldSQL = $filterForm -> getField( 'idProjectType' );
       // $JFormFieldSQL -> __set( 'query', "select 1 as value, 1 as idProjectType ");
        $JFormFieldSQL -> setForm( $filterForm );
        $projectTypesIds = $dataUtils -> getSalesManProjectTypes( Factory::getUser() );
        if ( count ( $projectTypesIds ) > 0 ):
            $filterForm ->setFieldAttribute ( 'idProjectType', 'query', "select id as value, projectType as idProjectType from #__elg_ergon_projecttypes where id in (" . implode(',', $projectTypesIds ). ")  order by ordering ");
        else:
            $filterForm ->setFieldAttribute ( 'idProjectType', 'type', 'list');
        endif;
        $forms['filters'] = $filterForm; //JForm::getInstance('findbyphone', Utils::getDefaultFormPath() .'/filters.xml');
        $state->set('forms',$forms);
       //$state->set('data', $data);
       
        return parent::getState();
     }
     
     
    
}
