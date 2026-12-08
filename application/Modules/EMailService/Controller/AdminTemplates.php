<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\EMailService;

use http\Exception\RuntimeException;
use Jet\DataListing;
use Jet\MVC_Controller_Router_Interface;
use JetApplication\Admin_CRUD_Controller;
use JetApplication\Admin_CRUD_Entity_Interface;

class Controller_AdminTemplates extends Admin_CRUD_Controller
{
	
	protected string $view_scripts_relative_dir = 'templates/';
	
	protected string $updated_log_event = 'email_template_updated';
	protected string $updated_log_message = 'e-mail template updated';
	protected string $updated_ui_message = 'e-mail template <b>%TITLE%</b> has been updated';
	
	protected string $edit_navigation_title = 'e-mail template edit <b>%TITLE%</b>';
	protected string $view_navigation_title = 'e-mail template  detail <b>%TITLE%</b>';
	
	protected function listingFactory(): DataListing
	{
		return new EMailTemplateText_Listing();
	}
	
	public function getControllerRouter(): MVC_Controller_Router_Interface
	{
		if(!$this->router) {
			$this->router = parent::getControllerRouter();
			$this->router->action('add')->setAuthorizer(function() { return false; });
			$this->router->action('delete')->setAuthorizer(function() { return false; });
		}
		return $this->router;
	}

	
	protected function newItemFactory(): Admin_CRUD_Entity_Interface
	{
		throw new RuntimeException('Manual creation is not allowed');
	}
	
	/** @noinspection PhpIncompatibleReturnTypeInspection */
	protected function itemGetter( int|string $id ): ?Admin_CRUD_Entity_Interface
	{
		return EMailTemplateText::get( (string)$id );
	}
	
	protected function getActionToACLMap(): array
	{
		return [
			'listing' => Main::ACTION_GET_TEMPLATE,
			'view'    => Main::ACTION_GET_TEMPLATE,
			'edit'    => Main::ACTION_UPDATE_TEMPLATE,
			'add'     => '',
			'delete'  => '',
		];
	}
}
