<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\EMailService;

use Jet\DataListing;
use JetApplication\Admin_CRUD_Controller;
use JetApplication\Admin_CRUD_Entity_Interface;

class Controller_AdminLayouts extends Admin_CRUD_Controller
{
	protected string $view_scripts_relative_dir = 'layouts/';
	
	protected string $created_log_event = 'email_layout_created';
	protected string $created_log_message = 'Article created';
	protected string $created_ui_message = 'e-mail layout <b>%TITLE%</b> has been created';
	
	protected string $updated_log_event = 'email_layout_updated';
	protected string $updated_log_message = 'Article updated';
	protected string $updated_ui_message = 'e-mail layout <b>%TITLE%</b> has been updated';
	
	protected string $deleted_log_event = 'email_layout_deleted';
	protected string $deleted_log_message = 'Article deleted';
	protected string $deleted_ui_message = 'e-mail layout <b>%TITLE%</b> has been deleted';
	
	protected string $edit_navigation_title = 'Edit e-mail layout <b>%TITLE%</b>';
	protected string $view_navigation_title = 'e-mail layout detail <b>%TITLE%</b>';
	
	protected function listingFactory(): DataListing
	{
		return new EMailLayout_Listing();
	}
	
	protected function newItemFactory(): Admin_CRUD_Entity_Interface
	{
		$new_item = new EMailLayout();
		
		return $new_item;
	}
	
	protected function itemGetter( int|string $id ): ?Admin_CRUD_Entity_Interface
	{
		return EMailLayout::get( (string)$id );
	}
	
	protected function getActionToACLMap(): array
	{
		return [
			'listing' => Main::ACTION_GET_LAYOUT,
			'view'    => Main::ACTION_GET_LAYOUT,
			'add'     => Main::ACTION_ADD_LAYOUT,
			'edit'    => Main::ACTION_UPDATE_LAYOUT,
			'delete'  => Main::ACTION_DELETE_LAYOUT,
		];
	}
}
