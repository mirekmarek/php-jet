<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Web\UI;

use Jet\Application_Module;
use Jet\MVC;
use Jet\SysConf_Jet_Form;
use Jet\SysConf_Jet_UI;
use JetApplication\Application_Service_Web_UI;

/**
 *
 */
class Main extends Application_Module implements Application_Service_Web_UI
{
	
	public function initUI(): void
	{
		SysConf_Jet_UI::setViewsDir( $this->getViewsDir() . 'ui/' );
		SysConf_Jet_Form::setDefaultViewsDir( $this->getViewsDir() . 'form/' );
		MVC::getBase()->setLayoutsPath( $this->getModuleManifest()->getModuleDir() . 'layouts/' );
	}
}