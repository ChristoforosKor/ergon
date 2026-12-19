<?php

/**
 * @copyright (C) 2013-2016, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
  use Joomla\CMS\Factory;
 /**
  * Notification for project type 10 (Eshop Problem).
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgNotifier10
{ 
    const USER_GROUP = 10;
    
    /**
     * Send the notification to sales men for new projected assigned to them
     * @param stdClass $data Data needed. Are database connection, id of project, id of sales man
     */
    public function notify($data, $user = null)
    {
        $mail = new PHPMailer();
        switch ( $data -> idStep)
        {
            case 1: 
                 $mail -> Subject = "Πρόβλημα Eshop - Ειδοποιήσεις Κριμάτογλου" ;
                break;
            case 103:
//                if ( $data -> idProjectStepState == 3 )
//                {
                    $mail -> Subject = "Πρόβλημα Eshop - Ειδοποιήσεις Κριμάτογλου " ;
//                }
//                else 
//                {
//                    $mail -> Subject = "Πρόβλημα Eshop - Ειδοποιήσεις Κριμάτογλου " ;
//                }
                break;
            case 110:
                $mail -> Subject = "Πρόβλημα Eshop - Ειδοποιήσεις Κριμάτογλου " ;
                break;
        }
        $mail -> CharSet = 'UTF-8';
        $mail -> FromName = "Krimatoglou";
        $mail -> From = "info@krimatoglou.com";
      
        $mail -> IsHTML();
        if ( !isset( $data -> email ) )
        {
            if ( $user === null )
            {
                $user = Factory::getUser();
            }
           
            $name = $user -> name;
            $idProject = $data -> idProject;
            $idStep = $data -> idStep;
            $mail -> AddAddress($user->email);
        }
        else 
        {
            $name = $data -> name;
            $idProject = $data -> idProject;
            $idStep = $data -> idStep;
            $mail -> AddAddress($data -> email);
        }
        $mail -> Body = self::getMailTemplate($name, $idProject, $idStep);
        $mail -> Send();
       
    }
    
    
    private function getMailTemplate($name, $idProject, $idStep, $idProjectStepState = null)
    {
       if ( $idStep == 1)
       {
           return 'Χαίρεται κε/κα ' . $name . '<br>Δημιουργήθηκε  ή τροποποίηθηκε μια καταγραφή για Πρόβλημε με eshop και κωδικό <a href=\"http://ergon.krimatoglou.e-logism.gr/index.php?option=com_elgergon&Itemid=113&view=project&id=' . $idProject . '#projectSteps\">' . $idProject . '</a>.<br><br><a href=\"http://ergon.krimatoglou.e-logism.gr/index.php?option=com_elgergon&Itemid=113&view=project&id=' . $idProject  . '#projectSteps\">Κωδικός: ' . $idProject . ' (Πατήστε για προβολή στοιχείων)</a>';
       }
        
        if ( $idStep == 103)
        {
//            if ( $idProjectStepState == 3 )
//            {
//                return $this ->getStep3MailBody ($name, $idProject);
//            }
//            else
//            {
               return 'Χαίρεται κε/κα ' . $name . '<br>Η καταγραφή με κωδικό  <a href=\"http://ergon.krimatoglou.e-logism.gr/index.php?option=com_elgergon&Itemid=113&view=project&id=' . $idProject . '#projectSteps\">' . $idProject . '</a> Πρόβλημα σε Eshop τροποποιήθηκε.<br><br><a href=\"http://ergon.krimatoglou.e-logism.gr/index.php?option=com_elgergon&Itemid=113&view=project&id=$idProject#projectSteps\">Κωδικός: ' . $idProject . ' (Πατήστε για προβολή στοιχείων)</a>';
//             }
        }
        
        if ( $idStep == 110)
        {
            return 'Χαίρεται κε/κα ' . $name . '<br>Η καταγραφή με κωδικό  <a href=\"http://ergon.krimatoglou.e-logism.gr/index.php?option=com_elgergon&Itemid=113&view=project&id=' . $idProject . '#projectSteps\">' . $idProject . '</a> Πρόβλημα σε Eshop τροποποιήθηκε.<br><br><a href=\"http://ergon.krimatoglou.e-logism.gr/index.php?option=com_elgergon&Itemid=113&view=project&id=$idProject#projectSteps\">Κωδικός: ' . $idProject . ' (Πατήστε για προβολή στοιχείων)</a>';
             //   return $this ->getStep3MailBody($name, $idProject);            
        }
    }
    
//    private function getStep3MailBody( $name, $idProject)
//    {
//          return 'Χαίρεται κε/κα ' .  $name . '.<br>Η καταγραφή με κωδικό  <a href=\"http://ergon.krimatoglou.e-logism.gr/index.php?option=com_elgergon&Itemid=113&view=project&id=$idProject#projectSteps\">' . $idProject . '</a> Πρόβλημα σε Eshop προχώρησε ή τροποποιήθηκε στο 3ο βήμα .<br><br><a href=\"http://ergon.krimatoglou.e-logism.gr/index.php?option=com_elgergon&Itemid=113&view=project&id=$idProject#projectSteps\">Κωδικός: ' . $idProject . ' (Πατήστε για προβολή στοιχείων)</a>';
//    }
}