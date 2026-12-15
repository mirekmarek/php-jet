<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\Auth\Admin\Users;

use JetApplicationModule\Admin\Auth\Entity\Administrator;

use Jet\MVC_Controller_Router_CRUD;
use Jet\DataListing;
use Jet\Http_Request;
use Jet\UI_messages;
use Jet\Http_Headers;
use Jet\Tr;

use JetApplication\Admin_CRUD_Controller;
use JetApplication\Entity_Interface;


class Controller_Main extends Admin_CRUD_Controller
{
	protected string $create_button_label = 'Create new user';
	protected string $create_title = 'Create new user';
	
	protected string $created_log_event = 'admin_user_created';
	protected string $created_log_message = 'Admin user created';
	protected string $created_ui_message = 'User <b>%TITLE%</b> has been created';
	
	protected string $updated_log_event = 'admin_user_updated';
	protected string $updated_log_message = 'Admin user updated';
	protected string $updated_ui_message = 'User <b>%TITLE%</b> has been updated';
	
	protected string $deleted_log_event = 'admin_user_deleted';
	protected string $deleted_log_message = 'Admin user deleted';
	protected string $deleted_ui_message = 'User <b>%TITLE%</b> has been deleted';
	
	protected string $edit_navigation_title = 'Edit User <b>%TITLE%</b>';
	protected string $view_navigation_title = 'User detail <b>%TITLE%</b>';
	
	protected array $action_to_ACL_map = [
		'listing'        => Main::ACTION_GET,
		'view'           => Main::ACTION_GET,
		'add'            => Main::ACTION_ADD,
		'edit'           => Main::ACTION_UPDATE,
		'delete'         => Main::ACTION_DELETE,
		'reset_password' => Main::ACTION_UPDATE,
	];
	
	public function getControllerRouter(): MVC_Controller_Router_CRUD
	{
		if(!$this->router) {
			$this->router = parent::getControllerRouter();
			
			$this->router->addAction( 'reset_password', Main::ACTION_UPDATE )
				->setResolver( function() {
					return (
						Http_Request::GET()->getString( 'action' ) == 'reset_password' &&
						($this->item = $this->itemGetter(Http_Request::GET()->getInt( 'id' )))
					);
				} )
				->setURICreator( function( $id ) {
					return Http_Request::currentURI( [
						'id' => $id,
						'action' => 'reset_password'
					] );
				} );
			
		}
		
		return $this->router;
	}
	
	protected function listingFactory(): DataListing
	{
		return new Listing();
	}
	
	protected function newItemFactory(): Entity_Interface
	{
		return new Administrator();
	}
	
	protected function itemGetter( int|string $id ): ?Entity_Interface
	{
		return Administrator::get( (string)$id );
	}
	
	public function reset_password_Action(): void
	{
		/**
		 * @var Administrator $user
		 */
		$user = $this->item;
		
		$user->resetPassword();
		UI_messages::success( Tr::_( 'Password has been re-generated', ['USERNAME' => $user->getUsername()] ) );
		Http_Headers::reload( [], ['action'] );
		
	}
	
}
