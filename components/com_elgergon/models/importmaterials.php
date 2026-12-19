<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 require JPATH_COMPONENT_SITE . '/models/datautils.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/php/spout/src/Spout/Autoloader/autoload.php';
 jimport('joomla.filesystem.file');
 use Box\Spout\Reader\ReaderFactory;
 use Box\Spout\Common\Type;

 /**
  * Data dry asphaltic save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelImportMaterials extends JModelDatabase
 { 
    
    function setState(JRegistry $state) 
    {
        $storage = JPATH_SITE . '/media/com_elgergon';
        $file = $state -> get('materials');
        $fileName = JFile::makeSafe($file['name']);
        
        
        // $file = 'materials.ods'; // this is for testing. Should be removed.
        if ($fileName !== ''):
            $src = $file['tmp_name'];
            $dest = $storage . '/' . $fileName;
            JFile::upload($src, $dest);
            $data = []; //Code, Description, price, priceWholeSales, priceBuy (implied: idUnit =3, idProjectType = 16)
            $reader = ReaderFactory::create(Type::ODS);
            $reader -> open( $storage . '/' . $fileName);
            foreach ( $reader ->getSheetIterator() as $sheet):
                $i = 0;
                foreach ( $sheet -> getRowIterator() as $row):
                   $data [] = $row;
                endforeach;
                unset($row);
                break;
            endforeach;
            unset($sheet);
            $this ->  insert2TmpTable($this -> getDb(), $data);
            $reader -> close();
            $this ->insert2Materials($this -> getDb());
            unlink($storage . '/' . $fileName);
        endif;
    }    
    
    function insert2TmpTable($db, $data)
    {
        
        $db -> setQuery('truncate #__elg_ergon_materialtoimport') -> execute();
        $columns = ['sCode', 'Description', 'price', 'priceWholeSales', 'priceBuy' ];
        $query = $db -> getQuery(true);
        
        $query -> insert( $db -> quoteName("#__elg_ergon_materialtoimport"))
                -> columns( $db -> quoteName($columns));
        $values = [];
        forEach($data as $row):
            if ($row[0] === 'Code' ):
                continue;
            endif;
            $values [] = implode(',', $db -> quote($row));
        endforeach;
        unset($row);
        $query -> values ( $values );
        $db -> setQuery($query) -> execute();
    }
    
    private function insert2Materials($db)
    {
        $query = " update #__elg_ergon_material m 
        inner join #__elg_ergon_materialtoimport im on m.code =im.sCode and m.idProjectType = 16
        set material = im.Description, language = 'el-GR', m.idUnit = 3, unitPrice = im.price, unitPriceBuy = im.priceBuy, unitPriceWholeSales = im.priceWholeSales";
        $db -> setQuery($query) -> execute();
         
        $query = "insert into haedf_elg_ergon_material
                (idProjectType, code, material, language, idUnit, unitPrice, unitPriceBuy, unitPriceWholeSales)
               select  16 as idProjectType,  sCode, Description, 'el-GR', 3 as idUnit, price, priceBuy, priceWholeSales
               from haedf_elg_ergon_materialtoimport im 
               left join  haedf_elg_ergon_material m on m.code = im.sCOde where m.code is null";
        $db -> setQuery($query) -> execute();
    }
    
}