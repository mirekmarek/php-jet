<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Operation;
use Jet\Logger;
use Jet\Tr;
use Jet\UI;
use Jet\UI_button;
use Jet\UI_messages;

abstract class Admin_CRUD_Listing_Operation_Delete extends DataListing_Operation
{
	public const KEY = 'delete';
	protected string $title = 'Delete';
	
	protected string $deleted_log_event;
	protected string $deleted_log_message;
	protected string $deleted_ui_message;
	
	protected function itemGetter( string|int $id ) : ?Entity_Interface
	{
		return $this->listing->itemGetter( $id );
	}
	
	public function canBeHandled() : bool
	{
		return $this->listing->getItemOperator()->userCanDelete();
	}
	
	public function renderForm() : string
	{
		return Application_Service_Admin::DataListingUI()->renderListingOperationForm(
			operation: $this,
			confimation_button: UI::button_delete()->setType(UI_button::TYPE_SUBMIT)
		);
		
	}
	
	public function perform(): void
	{
		foreach( $this->getPefrormIds() as $id ) {
			$item = $this->itemGetter( $id );
			if(!$item) {
				continue;
			}
			
			$item->delete();
			
			Logger::success(
				event: $this->deleted_log_event,
				event_message: $this->deleted_log_message,
				context_object_id: $item->getId(),
				context_object_name: $item->getTitle(),
				context_object_data: $item
			);
			
			
			UI_messages::warning(
				Tr::_( $this->deleted_ui_message, ['TITLE' => $item->getTitle()] )
			);
			
		}
		
	}
	
}