<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\InfoBoxes\Admin;

use Jet\DataListing;
use JetApplication\Admin_CRUD_Controller;
use JetApplication\Entity_Interface;

use JetApplicationModule\Content\InfoBoxes\Entity\InfoBox;

class Controller_Main extends Admin_CRUD_Controller
{
	protected string $create_button_label = 'Create new info box';
	protected string $create_title = 'Create new info box';
	
	protected string $created_log_event = 'info_box_created';
	protected string $created_log_message = 'Info Box created';
	protected string $created_ui_message = 'Info Box <b>%TITLE%</b> has been created';
	
	protected string $updated_log_event = 'info_box_updated';
	protected string $updated_log_message = 'Info Box updated';
	protected string $updated_ui_message = 'Info Box <b>%TITLE%</b> has been updated';
	
	protected string $deleted_log_event = 'info_box_deleted';
	protected string $deleted_log_message = 'Info Box deleted';
	protected string $deleted_ui_message = 'Info Box <b>%TITLE%</b> has been deleted';
	
	protected string $edit_navigation_title = 'Edit info box <b>%TITLE%</b>';
	protected string $view_navigation_title = 'Info Box detail <b>%TITLE%</b>';
	
	protected array $action_to_ACL_map = [
		'listing' => Main::ACTION_GET,
		'view'    => Main::ACTION_GET,
		'add'     => Main::ACTION_ADD,
		'edit'    => Main::ACTION_UPDATE,
		'delete'  => Main::ACTION_DELETE,
	];

	
	protected function listingFactory(): DataListing
	{
		return new Listing();
	}
	
	protected function itemGetter( int|string $id ): ?Entity_Interface
	{
		return InfoBox::get( (string)$id );
	}
	
	protected function newItemFactory(): Entity_Interface
	{
		$new_item = new InfoBox();
		$new_item->initLocalized();
		
		return $new_item;
	}
	
}
