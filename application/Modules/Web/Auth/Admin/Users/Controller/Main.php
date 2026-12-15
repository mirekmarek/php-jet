<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Web\Auth\Admin\Users;

use JetApplicationModule\Web\Auth\Entity\Visitor;

use Jet\DataListing;

use JetApplication\Admin_CRUD_Controller;
use JetApplication\Entity_Interface;


class Controller_Main extends Admin_CRUD_Controller
{
	protected string $created_log_event = 'visitor_created';
	protected string $created_log_message = 'Visitor created';
	protected string $created_ui_message = 'User <b>%TITLE%</b> has been created';
	
	protected string $updated_log_event = 'visitor_updated';
	protected string $updated_log_message = 'Visitor updated';
	protected string $updated_ui_message = 'User <b>%TITLE%</b> has been updated';
	
	protected string $deleted_log_event = 'visitor_deleted';
	protected string $deleted_log_message = 'Visitor deleted';
	protected string $deleted_ui_message = 'User <b>%TITLE%</b> has been deleted';
	
	protected string $edit_navigation_title = 'Edit User <b>%TITLE%</b>';
	protected string $view_navigation_title = 'User detail <b>%TITLE%</b>';
	
	protected array $action_to_ACL_map = [
		'add'     => false,
		'listing' => Main::ACTION_GET,
		'view'    => Main::ACTION_GET,
		'edit'    => Main::ACTION_UPDATE,
		'delete'  => Main::ACTION_DELETE,
	];
	
	protected function listingFactory(): DataListing
	{
		return new Listing();
	}
	
	protected function newItemFactory(): Entity_Interface
	{
		return new Visitor();
	}
	
	protected function itemGetter( int|string $id ): ?Entity_Interface
	{
		return Visitor::get( (string)$id );
	}
}
