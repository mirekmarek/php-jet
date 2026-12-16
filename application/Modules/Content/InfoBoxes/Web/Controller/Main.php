<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\InfoBoxes\Web;

use Jet\MVC_Controller_Default;
use Jet\MVC_Controller_Router;
use JetApplicationModule\Content\InfoBoxes\Entity\InfoBox_Localized;

class Controller_Main extends MVC_Controller_Default
{
	protected ?MVC_Controller_Router $router = null;
	protected ?InfoBox_Localized $info_box = null;

	public function resolve() : string|false
	{
		//TODO:
		return false;
	}

	
	public function detail_Action(): void
	{
		$info_box = $this->info_box;
		
		$this->view->setVar( 'info_box', $info_box );

		$this->output( 'default' );
	}
}