<?php

/**
 * @copyright (C) 2013-2016, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
  
 /**
  * Notification to sales men.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgNotifier16
{ 
    
    /**
     * Send the notification to sales men for new projected assigned to them
     * @param stdClass $data Data needed. Are database connection, id of project, id of sales man
     */
    public function notify($data)
    {
        $mail = new PHPMailer();
        $mail -> CharSet = 'UTF-8';
        $mail -> FromName = "Krimatoglou lighting";
        $mail -> From = "info@krimatoglou.com";
        $mail -> Subject = "Νέα έργο από Krimatoglou Lighting" ;
        $mail -> IsHTML();
        $user = $data -> db -> setQuery("select u.name, u.email from #__users u inner join #__user_usergroup_map um on u.id = um.user_id and um.group_id = 17 and u.block = 0 and u.id = $data->idUser") -> loadObject();
        if ($user != ''):
            $mail -> AddAddress($user->email);
            $mail -> Body = self::getMailTemplate($user, $data -> idProject);
            $mail -> Send();
        endif;
    }
    
    
    private function getMailTemplate($user, $idProject)
    {
        return "Καλησπέρα κε/κα $user->name ένα νέο έργο με κωδικό $idProject καταχωρήθηκε στο σύστημα καταγραφής neon green.<br/><a href=\"http://ergon.krimatoglou.e-logism.gr/index.php?option=com_elgergon&Itemid=113&view=project&id=$idProject#projectSteps\">Δείτε το έργο</a>";
    }
}