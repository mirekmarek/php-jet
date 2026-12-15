<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\Translator\GTranslate;


use JetApplication\Admin_ControlCentre_Module_Controller;

class Controller_ControlCentre extends Admin_ControlCentre_Module_Controller {
	
	public function default_Action() : void
	{
		/** @var Main $module */
		$module = $this->getModule();
		
		$main_config = $module->getGeneralConfig();
		$form = $main_config->createForm('config_form');
		
		Main::handleStandardForm( $form, $main_config );
		
		$this->view->setVar('config', $main_config);
		$this->view->setVar('form', $form);
		
		$this->output('control-centre/default');
	}
}