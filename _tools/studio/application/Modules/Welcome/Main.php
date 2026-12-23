<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetStudioModule\Welcome;

use JetStudio\JetStudio_Module;
use JetStudio\JetStudio_Module_Service_Welcome;

class Main extends JetStudio_Module implements JetStudio_Module_Service_Welcome
{
	public function renderMenu() : string
	{
		$view = $this->getView();
		return $view->render('menu');
	}
}
