<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Articles\Admin;

use Jet\DataListing;
use JetApplication\Admin_CRUD_Controller;
use JetApplication\Admin_CRUD_Entity_Interface;

use JetApplicationModule\Content\Articles\Entity\Article;
use Jet\Data_DateTime;

class Controller_Main extends Admin_CRUD_Controller
{
	protected string $create_button_label = 'Create new article';
	protected string $create_title = 'Create new article';
	
	protected string $created_log_event = 'article_created';
	protected string $created_log_message = 'Article created';
	protected string $created_ui_message = 'Article <b>%TITLE%</b> has been created';
	
	protected string $updated_log_event = 'article_updated';
	protected string $updated_log_message = 'Article updated';
	protected string $updated_ui_message = 'Article <b>%TITLE%</b> has been updated';
	
	protected string $deleted_log_event = 'article_deleted';
	protected string $deleted_log_message = 'Article deleted';
	protected string $deleted_ui_message = 'Article <b>%TITLE%</b> has been deleted';
	
	protected string $edit_navigation_title = 'Edit article <b>%TITLE%</b>';
	protected string $view_navigation_title = 'Article detail <b>%TITLE%</b>';
	
	protected function listingFactory(): DataListing
	{
		return new Listing();
	}
	
	protected function newItemFactory(): Admin_CRUD_Entity_Interface
	{
		$new_item = new Article();
		$new_item->initLocalized();
		
		foreach($new_item::getLocales() as $locale) {
			$new_item->getLocalized( $locale )->setDateTime( Data_DateTime::now() );
		}
		
		return $new_item;
	}
	
	protected function itemGetter( int|string $id ): ?Admin_CRUD_Entity_Interface
	{
		return Article::get( (string)$id );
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
}
