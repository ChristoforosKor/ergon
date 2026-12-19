<?php

class ViewsCommons
{
    public static function setFProgramChangedScript() {
        $doc = JFactory::getDocument();
        $script = " 
                    function fProgramChanged()
                    {
                        if($('idFinancialProgram').get('value') == 0) 
                        {
                            $('idBank').getParent('.formelm').setStyle('display', 'none');
                            $('idEnergyInspectorHolder').getParent('.formelm').setStyle('display', 'none');
                            $('idBankContactHolder').getParent('.formelm').setStyle('display', 'none');
                            $('idBankContact').set('value', null);
                            $('idEnergyInspector').set('value', 0);
                            $('idBankContact').set('value', null);
                        }
                        else
                        {
                            $('idBank').getParent('.formelm').setStyle('display', 'block');
                            $('idEnergyInspectorHolder').getParent('.formelm').setStyle('display', 'block');
                            $('idBankContactHolder').getParent('.formelm').setStyle('display', 'block');
                            
                            $('idBank').set('value', 1);
                        }
                    }
                ";
        $doc->addScriptDeclaration($script);
        
       
    }
}
?>
