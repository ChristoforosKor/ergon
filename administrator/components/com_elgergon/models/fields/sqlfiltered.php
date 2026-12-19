<?php

/**
 * elogism's from fields library
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 JFormHelper::loadFieldClass('sql');
 
 
 /**
  * Extension to standard sql filed that allows to filter the query
  * @package e-logism.joomla.models;
  * @subpackage forms.fields
  * @author Christoforos J. Korifidis
  * @version 1.0
  * 
  */



class JFormFieldSQLFiltered extends JFormFieldSQL {
   
    public $type = 'SQLFiltered';

    protected function getOptions() {
        $filterValue = $this->element['filter'];
        $filterCol = $this->element['filtercol'];
       
        $query = $this->element['query'];
        
            if($filterValue == '' ) {
                $query = str_replace('{filter}', '', $query);
            }
            else {
                $query = str_replace('{filter}', ' where ' . $filterCol . ' = ' . $filterValue, $query);
                unset($this->element->option);
            }
         $this->element['query'] =  $query ;
         return  parent::getOptions();        
    }
}

?>
