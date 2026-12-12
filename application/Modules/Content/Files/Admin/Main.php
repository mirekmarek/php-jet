<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Files\Admin;

use Jet\Application_Module;
use Jet\Factory_MVC;
use Jet\Form_Field;
use Jet\Translator;
use JetApplication\Application_Service_Admin_FileManager;
use JetApplication\Admin_CRUD_Entity_Interface;

/**
 *
 */
class Main extends Application_Module implements Application_Service_Admin_FileManager
{
	public const ADMIN_MAIN_PAGE = 'files';
	
	public const ACTION_GET_DIRECTORY = 'get_directory';
	public const ACTION_ADD_DIRECTORY = 'add_directory';
	public const ACTION_UPDATE_DIRECTORY = 'update_directory';
	public const ACTION_DELETE_DIRECTORY = 'delete_directory';
	
	public const ACTION_ADD_FILE = 'add_file';
	public const ACTION_UPDATE_FILE = 'update_file';
	public const ACTION_DELETE_FILE = 'delete_file';
	
	public function includeSelectFileDialog(): string
	{
		
		return Translator::setCurrentDictionaryTemporary(
			$this->module_manifest->getName(),
			function() {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				return $view->render('dialog/select-file/hook');
			}
		);
		
	}
	
	public function renderSelectFileWidget(
		Admin_CRUD_Entity_Interface $context_object,
		string $context_specification,
		Form_Field $form_field
	) : string
	{
		$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		$view->setVar( 'context_object_class', get_class($context_object) );
		$view->setVar( 'context_object_id', $context_object->getId() );
		$view->setVar( 'context_specification', $context_specification );
		$view->setVar( 'form_field', $form_field );
		
		return Translator::setCurrentDictionaryTemporary(
			$this->module_manifest->getName(),
			function() use ($view) {
				return $view->render('widget/select-file');
			}
		);
	}
	
}
