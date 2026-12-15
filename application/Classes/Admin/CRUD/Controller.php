<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing;
use Jet\DataListing_ItemOperator_Standard;
use Jet\Http_Headers;
use Jet\Http_Request;
use Jet\Logger;
use Jet\MVC_Controller_Default;
use Jet\MVC_Controller_Router_CRUD;
use Jet\Navigation_Breadcrumb;
use Jet\Tr;
use Jet\UI;
use Jet\UI_messages;

abstract class Admin_CRUD_Controller  extends MVC_Controller_Default
{
	
	protected ?MVC_Controller_Router_CRUD $router = null;
	protected ?DataListing $listing = null;
	protected ?Application_Service_Admin_DataListingUI $listing_ui = null;
	
	protected ?Entity_Interface $item = null;
	
	protected string $create_button_label = 'Create new item';
	protected string $create_title = 'Create new item';

	protected string $created_log_event;
	protected string $created_log_message;
	protected string $created_ui_message = 'Item <b>%TITLE%</b> has been created';
	
	protected string $updated_log_event;
	protected string $updated_log_message;
	protected string $updated_ui_message = 'Item <b>%TITLE%</b> has been updated';
	
	protected string $deleted_log_event;
	protected string $deleted_log_message;
	protected string $deleted_ui_message = 'Item <b>%TITLE%</b> has been deleted';
	
	
	protected string $edit_navigation_title = 'Edit item <b>%TITLE%</b>';
	protected string $view_navigation_title = 'Item detail <b>%TITLE%</b>';
	
	protected string $view_scripts_relative_dir = '';
	
	/** @var array<string,string|false>  */
	protected array $action_to_ACL_map;
	
	abstract protected function listingFactory() : DataListing;
	abstract protected function newItemFactory() : Entity_Interface;
	abstract protected function itemGetter( string|int $id ) : ?Entity_Interface;
	
	/**
	 * @return array<string,string|false>
	 */
	protected function getActionToACLMap() : array
	{
		return $this->action_to_ACL_map;
	}
	
	public function getControllerRouter(): MVC_Controller_Router_CRUD
	{
		if( !$this->router ) {
			$this->router = new MVC_Controller_Router_CRUD(
				controller: $this,
				item_catcher: function( $id ) : bool {
					$this->item = $this->itemGetter($id);
					return (bool)$this->item;
				},
				actions_map: $this->getActionToACLMap()
			);
		}
		
		return $this->router;
	}
	
	protected function getListing() : DataListing
	{
		if(!$this->listing) {
			$this->listing = $this->listingFactory();
			$this->listing->setItemOperator( new DataListing_ItemOperator_Standard($this->router) );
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
	
	
	public function listing_Action(): void
	{
		$listing_ui = $this->getListingUI();
		
		if( ($add_uri = $this->getControllerRouter()->action( 'add' )->URI()) ) {
			$listing_ui->setCreateButton(
				UI::button_create( Tr::_( $this->create_button_label ) )->setUrl( $add_uri )
			);
		}
		
		$this->content->output( $listing_ui->render() );
	}
	
	protected function setupAddAction() : void
	{
	}
	
	protected function setupViewAction() : void
	{
	}
	
	protected function setupEditAction() : void
	{
	}
	
	
	public function add_Action(): void
	{
		Navigation_Breadcrumb::addURL( Tr::_( $this->create_title ) );
		
		$new_item = $this->newItemFactory();
		
		$form = $new_item->getAddForm();
		
		if( $new_item->catchAddForm() ) {
			$new_item->save();
			
			Logger::success(
				event: $this->created_log_event,
				event_message: $this->created_log_message,
				context_object_id: $new_item->getId(),
				context_object_name: $new_item->getTitle(),
				context_object_data: $new_item
			);
			
			UI_messages::success(
				Tr::_( $this->created_ui_message , ['TITLE' => $new_item->getTitle()] )
			);
			
			Http_Headers::reload( ['id' => $new_item->getId()], ['action'] );
		}
		
		$this->view->setVar( 'listing_ui', $this->getListingUI() );
		$this->view->setVar( 'item', $new_item );
		$this->view->setVar( 'form', $form );
		
		$this->setupAddAction();
		
		$this->output( $this->view_scripts_relative_dir.'edit' );
	}
	
	
	protected function logAndConfirmItemUpdated() : void
	{
		$item = $this->item;
		
		Logger::success(
			event: $this->updated_log_event,
			event_message: $this->updated_log_message,
			context_object_id: $item->getId(),
			context_object_name: $item->getTitle(),
			context_object_data: $item
		);
		
		UI_messages::success(
			Tr::_( $this->updated_ui_message, ['TITLE' => $item->getTitle()] )
		);
		
	}

	public function edit_Action(): void
	{
		$item = $this->item;
		
		Navigation_Breadcrumb::addURL( Tr::_( $this->edit_navigation_title, ['TITLE' => $item->getTitle()] ) );
		
		
		$form = $item->getEditForm();
		
		if( $item->catchEditForm() ) {
			$item->save();
			
			$this->logAndConfirmItemUpdated();
			
			Http_Headers::reload();
		}
		
		$this->view->setVar( 'listing_ui', $this->getListingUI() );
		$this->view->setVar( 'item', $item );
		$this->view->setVar( 'form', $form );
		
		$this->setupEditAction();
		
		$this->output(  $this->view_scripts_relative_dir.'edit' );
	}
	
	/**
	 *
	 */
	public function view_Action(): void
	{
		$item = $this->item;
		
		Navigation_Breadcrumb::addURL(
			Tr::_( $this->view_navigation_title, ['TITLE' => $item->getTitle()] )
		);
		
		$form = $item->getEditForm();
		$form->setIsReadonly();
		
		$this->view->setVar( 'listing_ui', $this->getListingUI() );
		$this->view->setVar( 'item', $item );
		$this->view->setVar( 'form', $form );
		
		$this->setupViewAction();
		
		$this->output(  $this->view_scripts_relative_dir.'edit' );
	}
	
	public function delete_action(): void
	{
		$POST = Http_Request::POST();
		
		$item = $this->item;
		
		if( Http_Request::POST()->getString( 'delete' ) == 'yes' ) {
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
			
			Http_Headers::reload( [], [
				'action',
				'id'
			] );
		}
		
		/** @var Application_Service_Admin_UI $ui_service */
		$ui_service = Application_Service_Admin::UI();
		
		$this->content->output( $ui_service->renderDeleteConfirmation(
			item: $item,
			listing_ui: $this->getListingUI()
		) );
	}
	
	
}