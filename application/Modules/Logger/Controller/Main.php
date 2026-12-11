<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Logger;

use Jet\DataListing_ItemOperator;
use Jet\DataModel;
use Jet\Http_Request;

use Jet\MVC_Controller_Default;
use Jet\Tr;
use Jet\Navigation_Breadcrumb;
use JetApplication\Application_Service_Admin;
use JetApplication\Application_Service_Admin_DataListingUI;

/**
 *
 */
class Controller_Main extends MVC_Controller_Default
{
	
	protected ?Event $event = null;
	
	protected ?Listing $listing = null;
	protected ?Application_Service_Admin_DataListingUI $listing_ui = null;
	
	
	public function resolve(): bool|string
	{
		$GET = Http_Request::GET();
		if(
			($event_id=$GET->getInt('id')) &&
			($this->event=Event::load($event_id))
		) {
			return 'view';
		}
		
		return 'listing';
	}
	
	protected function getListing() : Listing
	{
		if(!$this->listing) {
			$this->listing = new Listing();
			$this->listing->setItemOperator( new class extends DataListing_ItemOperator {
				public function getEditURL( DataModel|string|int $item_or_id ): string
				{
					return Http_Request::currentURL(set_GET_params: ['id'=>$this->getId($item_or_id)]);
				}
				
				public function getDeleteURL( DataModel|string|int $item_or_id ): false
				{
					return false;
				}
				
				public function userCanEdit(): bool
				{
					return false;
				}
				
				public function userCanDelete(): bool
				{
					return false;
				}
			});
		}
		
		return $this->listing;
	}
	
	protected function getListingUI() : Application_Service_Admin_DataListingUI
	{
		if(!$this->listing_ui) {
			$listing = $this->getListing();
			$listing->handle();
			
			$this->listing_ui = Application_Service_Admin::DataListingUI();
			$this->listing_ui->init( $listing, $this->module );
			
		}

		return $this->listing_ui;
	}
	
	public function listing_Action() : void
	{
		
		$this->content->output( $this->getListingUI()->render() );
	}
	
	public function view_Action() : void
	{
		$event = $this->event;
		
		Navigation_Breadcrumb::addURL( Tr::_( 'View event <b>%ITEM_NAME%</b>', [ 'ITEM_NAME' => '['.$event->getId().'] '.$event->getEventMessage() ] ) );
		
		$this->view->setVar( 'listing_ui', $this->getListingUI() );
		$this->view->setVar( 'event', $event );
		
		$this->output( 'view' );
	}
	
}