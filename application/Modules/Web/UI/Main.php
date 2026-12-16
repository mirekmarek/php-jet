<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Web\UI;

use Jet\Application_Module;
use Jet\Data_Paginator;
use Jet\Factory_MVC;
use Jet\MVC;
use Jet\SysConf_Jet_Form;
use Jet\SysConf_Jet_UI;
use Jet\Tr;
use JetApplication\Application_Service_Web_UI;


class Main extends Application_Module implements Application_Service_Web_UI
{
	
	public function initUI(): void
	{
		SysConf_Jet_UI::setViewsDir( $this->getViewsDir() . 'ui/' );
		SysConf_Jet_Form::setDefaultViewsDir( $this->getViewsDir() . 'form/' );
		MVC::getBase()->setLayoutsPath( $this->getModuleManifest()->getModuleDir() . 'layouts/' );
	}
	
	public function renderPaginator( Data_Paginator $paginator ): string
	{
		return Tr::setCurrentDictionaryTemporary(
			dictionary: $this->module_manifest->getName(),
			action: function() use ($paginator) {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				$view->setVar('paginator', $paginator);
				
				return $view->render('paginator');
			}
		);
	}
}