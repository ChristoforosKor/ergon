<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
defined('_JEXEC') or die('Restricted access');

/**
 * Customer layout.
 * @package e-logism.joomla;
 * @subpackage layouts
 * @author Christoforos J. Korifidis
 *
 */
$data = $this->data->afterSales;

?>
<div class="elg">
    

        <div class="form"  >
            <h3>After sales Θερμοπρόσωψη</h3>
            <?php if($data != null) : 
               
                include JPATH_COMPONENT_SITE .'/layouts/aftersalesintro.php';
                ?>
            
            <table class="table">
                <tr>
                            
                    <td>Στου λαμπάδες τοποθετήθηκε πολυστερίνη;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->areLambadesOk); ?></strong></td>
                </tr>
                <tr>
                    <td>Η επιφάνεια που επενδύθηκε ήταν από:</td>
                    <td><strong><?php echo $data->cover; ?></strong></td>
                </tr>
                <tr>
                    <td>Το σημείο επαφής μεταξύ θερμοπρόσωψης και μαρμαροποδιών έχει στεγανοποιηθεί;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isMarblePointDry); ?></strong></td>
                </tr>
                <tr>
                    <td>Πραγματοποιήθηκε πλήρωση με τσιμέντο beto δαπέδου και πολυστερίνης;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isFloorFillOk) ?></strong></td>
                </tr>
                
                <tr>
                    <td>Έχει ενημερωθεί ο πελάτης για τους κανονισμούς τοποθέτησης πλακιδίων;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isCustomerRegulationInformed) ?></strong></td>
                </tr>
                <tr>
                    <td>Έχει ενημερωθεί ο πελάτης ότι στο βατό δώμα πρίν την τοποθέτηση πλακιδίων οφείλει να σταγανοποιήσει την τσιμεντοκονία του;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isCustomerVatoInformed); ?></strong></td>
                </tr>
                
                <tr>
                    <td>Στο τελείωμα της θερμοπρόσωψης που δεν τοποθετήθηκε μάρμαρο και εφόσον απαιτείται έγινε στεγανοποίηση;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isDryIfNeededOk); ?></strong></td>
                </tr>
                <tr>
                    <td>Υπάρχουν σωληνώσεις κεραίες που εκγιβωτίζονται μέσα στην θερμοπρόσωψη;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isTubeAntennas); ?></strong></td>
                </tr>
                <tr>
                    <td>Στο χαμηλότερα σημείο της θερμοπρόσωψης τοποθετήθηκε πλέγμα πίσω από την πολυστερίνη;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isLowerPolysterineOk); ?></strong></td>
                </tr>
                <tr>
                    <td>Σημεία που πρέπει να επισφραγιστούν με επαλοιφόμενο στεγανοποιητικό μονωτικό υλικό;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isMastichTapNeed); ?></strong>, <strong><?php echo $data->mastichpoint; ?></strong></td>
                   
                </tr>
                  <tr>
                    <td>Τοποθετήθηκαν βύσματα;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isVismataOk); ?></strong></td>
                   
                </tr>
                <tr>
                    <td>Υπάρχουν επικίνδυνα σημεία εισροής νερού στο έργο που θέλουν κάλυψη;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->areDangareousPoint); ?></strong></td>
                </tr>	
                <tr>
                    <td>Τι κόλλα χρησιμοποιήθηκε</td>
                    <td><strong><?php echo $data->gluekind; ?></strong></td>
                </tr>
                <tr>
                    <td>Πραγματοποιήθηκε καθαρισμός περιμετρικά του έργου μετά την ολοκλήρωσή του;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isCleanUpOk); ?></strong></td>
                </tr>
                <tr>               
                    <td>Θερμική απεικόνιση του έργου;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isThermalVisualOk); ?></strong></td>
                </tr>
                <tr>               
                    <td>Στις ακμές των ανοιγμάτων τοποθετήθηκαν πλέγματα;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isEdgeOk); ?></strong></td>
                </tr>
                
                
                <tr>
                    <td>Οπτική απεικόνιση του έργου;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isOpticalVisualOk); ?></strong></td>
                </tr>
                 <tr>               
                    <td>Ακολουθήθηκε η ορθή μέθοδος τοποθέτησης πολυστερίνης στις ακμές των ανοιγμάτων</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isEdgeRightMethodOk); ?></strong></td>
                </tr>
                <tr>
               
                    <td>Ταμπέλα τοποθετήθηκε;</td>
                    <td><strong><?php echo CommonUtils::getYesNo($data->isSignPlaced); ?></strong></td>
                </tr>
                <tr>
               
                    <td>Τι σύστημα τοποθετήθηκε;</td>
                    <td><strong><?php echo $data->systemtype; ?></strong></td>
                </tr>
                <tr>
                    <td>Τα απορρίματα εναποτέθηκαν σε:</td>
                    <td><strong><?php echo $data->garbagePlace ?></strong></td>
                </tr>
                <tr>
                    <td>Κωδ απόχρωσης και τύπος σοβά:</td>
                    <td><strong><?php echo $data->colorcode ?></strong></td>
                </tr>
                <tr>
                    <td>Σχόλια</td>
                </tr>
                <tr>
                    <td colspan="2">
                        <?php echo $data->afComments; ?>
                    </td>
                </tr>
             </tr>
             <tr>
                 <td style="width:45%;min-height:5em">O παραδίδων</td>
                 <td style="width:45%;min-height:5em" >Ο παραλαβών<td>
             </tr>
            </table>
            <?php endif; ?>
		<div class="clear-fix">&nbsp;</div>

		
                 <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?> 
    </div>
</div>

