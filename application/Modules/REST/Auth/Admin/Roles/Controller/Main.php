<?php

/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\REST\Auth\Admin\Roles;

use JetApplicationModule\REST\Auth\Entity\Role;

use Jet\DataListing;
use JetApplication\Admin_CRUD_Controller;
use JetApplication\Admin_CRUD_Entity_Interface;

class Controller_Main extends Admin_CRUD_Controller
{
	protected string $create_button_label = 'Create new role';
	protected string $create_title = 'Create new role';
	
	protected string $created_log_event = 'rest_api_role_created';
	protected string $created_log_message = 'Admin role created';
	protected string $created_ui_message = 'Role <b>%TITLE%</b> has been created';
	
	protected string $updated_log_event = 'rest_api_role_updated';
	protected string $updated_log_message = 'Admin role updated';
	protected string $updated_ui_message = 'Role <b>%TITLE%</b> has been updated';
	
	protected string $deleted_log_event = 'rest_api_role_deleted';
	protected string $deleted_log_message = 'Admin role deleted';
	protected string $deleted_ui_message = 'Role <b>%TITLE%</b> has been deleted';
	
	protected string $edit_navigation_title = 'Edit role <b>%TITLE%</b>';
	protected string $view_navigation_title = 'Role detail <b>%TITLE%</b>';
	
	protected function listingFactory(): DataListing
	{
		return new Listing();
	}
	
	protected function newItemFactory(): Admin_CRUD_Entity_Interface
	{
		return new Role();
	}
	
	protected function itemGetter( int|string $id ): ?Admin_CRUD_Entity_Interface
	{
		return Role::get( (string)$id );
	}
	
	protected function getActionToACLMap(): array
	{
		return [
			'listing' => Main::ACTION_GET,
			'view'    => Main::ACTION_GET,
			'add'     => Main::ACTION_ADD,
			'edit'    => Main::ACTION_UPDATE,
			'delete'  => Main::ACTION_DELETE,
		];
	}
	
	protected function setupAction() : void
	{
		$this->view->setVar( 'available_privileges_list', array_keys(Role::getAvailablePrivilegesList()) );
	}
	
	protected function setupAddAction() : void
	{
		$this->setupAction();
	}
	
	protected function setupViewAction() : void
	{
		$this->setupAction();
	}
	
	protected function setupEditAction() : void
	{
		$this->setupAction();
	}
	
}
