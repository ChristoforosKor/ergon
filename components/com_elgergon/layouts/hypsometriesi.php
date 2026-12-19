<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * hyspometries layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>

    
        <tbody>
        <?php 
        if(is_array($dh)) :
            $cnh =0;
            $sh = 0; 
            foreach($dh as $item) :  ?>
            <tr>

                <td colspan="2" class="right">
                    <?php echo $item->equation, ' = ', number_format($item->length1, 2, ",", ".") , " ", (isset($unit)? $unit : " m ");?>  
                </td>
            </tr>
        <?php 
            $cnh ++;
            $sh += $item->length1;
            endforeach; 
            unset($item);
         else:
             $cnh =1;
             $sh = 0;
         endif;  
        ?>
        </tbody>
        
   

