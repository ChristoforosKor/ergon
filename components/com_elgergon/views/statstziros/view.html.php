<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemview.php';
 /**
   * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewStatsTziros extends ItemView
{
    public function render () 
    {
        $state = $this->model->getState();
        $data = $state->get('data');
        $forms = $state->get('forms');
        $this->stData = $data['stats'];
        $this->fStats = $forms['stats'];
        $this->st1 = array();
        
        $this->s1Axia = 0;
        $this->s1Comision = 0;
        $this->s1Material = 0;
        $this->s1Salary = 0;
        $this->s1Profit = 0;
        $this->s1Population = 0;
        
        foreach($data['stats'] as $item):
            if( !isset( $this->st1[ $item[8] ] )):
                $this->st1[ $item[8] ] = array('label' => $item[1], 'data'=>array());
                $this->sum1[$item[8]] = array(0, 0, 0, 0, 0, 0, 0);
            endif;
            if( !isset( $this->st1[$item[8]]['data'][$item[0]] )):
                $this->st1[$item[8]]['data'][$item[0]] = array();
            endif;
            $profit = $item[2] - ($item[5] + $item[6] + $item[7]);
            $this->st1[$item[8]]['data'][$item[0]] = array( $item[2], $item[5], $item[6], $item[7], $profit, ($profit / $item[2]) * 100, $item[9]);
            $this->sum1[$item[8]][0] += $item[2];
            $this->sum1[$item[8]][1] += $item[5];
            $this->sum1[$item[8]][2] += $item[6];
            $this->sum1[$item[8]][3] += $item[7];
            $this->sum1[$item[8]][4] += $profit;
            $this->sum1[$item[8]][5] += $item[9];
            $this->s1Axia += $item[2];
            $this->s1Comision += $item[5];
            $this->s1Material += $item[6];
            $this->s1Salary += $item[7];
            $this->s1Profit += $profit;
            $this->s1Population += $item[9];
        endforeach;
        unset($item);
        $pts= array(0=>1, 1=>6, 2=>5, 3=>8, 4=>2, 5=>9, 6=>7, 7=>15, 8=>4);
        $this->st2 = array();
        $this->st2SP = array(1=>0, 6=>0, 5=>0, 8=>0, 2=>0, 9=>0, 7=>0, 15=>0, 4=>0);
        $this->st2SM =array(1=>0, 2=>0, 3=>0, 4=>0, 5=>0, 6=>0, 7=>0, 8=>0, 9=>0, 10=>0, 11=>0, 12=>0);
        $this->st2Tot = 0;
        for($m = 1; $m < 13; $m ++):
            $this->st2[$m] = array();
            foreach($pts as $pt):
                if(isset($this->st1[$pt]['data'][$m])):
                    $this->st2[$m][$pt] = $this->st1[$pt]['data'][$m][4];                    
                else:
                    $this->st2[$m][$pt] = 0;
                endif;
                $this->st2SP[$pt] +=  $this->st2[$m][$pt];
                $this->st2SM[$m] +=  $this->st2[$m][$pt];
                $this->st2Tot += $this->st2[$m][$pt];
            endforeach;
            unset($pt);
        endfor;
        
        JFactory::getDocument()->addStyleDeclaration('@media print{ #dateTo_img{display:none} #dateFrom_img{display: none} #statsProfits{font-size:10pt}}');
        JFactory::getDocument()->addStyleDeclaration(' .filters .form-group{width:30%}');
        return parent::render();
    }
}