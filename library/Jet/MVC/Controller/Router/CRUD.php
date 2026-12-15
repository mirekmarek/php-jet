<?php

namespace Jet;

use Closure;
use RuntimeException;


class MVC_Controller_Router_CRUD extends MVC_Controller_Router
{
	/**
	 * @var array<string,string|false>
	 */
	protected array $actions_map;
	
	protected Closure $item_catcher;
	
	protected bool $item_specified;
	protected string $id;
	protected string $action;
	
	/**
	 *
	 * @param MVC_Controller $controller
	 * @param Closure $item_catcher
	 * @param array<string,string|false> $actions_map
	 */
	public function __construct( MVC_Controller $controller, Closure $item_catcher, array $actions_map = [] )
	{
		parent::__construct( $controller );
		
		$this->actions_map = $actions_map;
		$this->item_catcher  = $item_catcher;
		
		$this->initAction_listing();
		$this->initAction_add();
		$this->initAction_edit();
		$this->initAction_view();
		$this->initAction_delete();
	}
	
	
	protected function resolvePrepare_getId() : string
	{
		return Http_Request::GET()->getString( 'id' );
	}
	
	protected function resolvePrepare_getAction() : string
	{
		return Http_Request::GET()->getString( 'action' );
	}
	
	protected function resolvePrepare_catchItem() : bool
	{
		$item_getter = $this->item_catcher;
		return (bool)$item_getter( $this->id );
	}
	
	protected function resolvePrepare() : void
	{
		
		$GET = Http_Request::GET();
		$this->action = $this->resolvePrepare_getAction();
		$this->id = $this->resolvePrepare_getId();
		$this->item_specified = $this->resolvePrepare_catchItem();
	}
	
	public function resolveItemAction( string $action ) : bool
	{
		return (
			$this->item_specified &&
			$action==$this->action
		);
	}
	
	public function addItemAction( string $action ) : MVC_Controller_Router_Action
	{
		return $this->addAction( $action )->setResolver(function() use ($action) {
			return $this->resolveItemAction( $action );
		});
		
	}
	
	public function getModuleACLAction( string $controller_action ) : string|false
	{
		if(!array_key_exists($controller_action, $this->actions_map)) {
			throw new RuntimeException('Controller action '.$controller_action.' is not mapped to ACL actions. Please specifi mapping int the Controller::$action_to_ACL_map property');
		}
		return $this->actions_map[$controller_action];
	}
	
	
	public function URICreator( string $action='', string $id='' ) : string
	{
		$unset_GET_params = ['id'=>'id', 'action'=>'action'];
		$set_GET_params = [];
		
		if($id) {
			$set_GET_params['id'] = $id;
			unset( $unset_GET_params['id'] );
		}
		
		if($action) {
			$set_GET_params['action'] = $action;
			unset( $unset_GET_params['action'] );
		}
		
		
		return Http_Request::currentURI( $set_GET_params, $unset_GET_params );
	}
	
	/**
	 * @param string $controller_action_name
	 * @param string $module_action_name
	 *
	 * @return MVC_Controller_Router_Action
	 */
	public function addAction( string $controller_action_name, string $module_action_name = '' ): MVC_Controller_Router_Action
	{
		$module_action_name = $this->getModuleACLAction( $controller_action_name );
		
		$action = new MVC_Controller_Router_Action( $this, $controller_action_name, $module_action_name?:'' );
		
		$this->actions[$controller_action_name] = $action;
		
		return $action;
	}
	
	
	public function initAction_listing() : void
	{
		/** @phpstan-ignore argument.type */
		$this->setDefaultAction( 'listing', $this->getModuleACLAction('listing') )
			->setURICreator( function() {
				return $this->URICreator();
			} );
	}
	
	protected function addProhibitedAction( string $action ) : void
	{
		$this->addAction( $action, '' )
			->setResolver( function() { return false;} )
			->setURICreator( function() {return false;} )
			->setResolver(function() {return false;});
	
	}
	
	public function initAction_add() : void
	{
		if(!$this->getModuleACLAction('add')) {
			$this->addProhibitedAction('add');
			return;
		}
		
		$this->addAction( 'add', $this->getModuleACLAction( 'add' ) )
			->setResolver( function() {
				return ($this->action == 'add');
			} )
			->setURICreator( function() {
				return $this->URICreator( action: 'add' );
			} );
		
	}
	
	public function initAction_edit() : void
	{
		if(!$this->getModuleACLAction('edit')) {
			$this->addProhibitedAction('edit');
			return;
		}
		
		$this->addAction( 'edit', $this->getModuleACLAction('edit') )
			->setResolver( function() {
				return $this->resolveItemAction('');
			} )
			->setURICreator( function( $id ) {
				return $this->URICreator(id: $id);
			} );
		
	}
	
	public function initAction_view() : void
	{
		/** @phpstan-ignore argument.type */
		$this->addAction( 'view', $this->getModuleACLAction('view') )
			->setResolver( function() {
				return $this->resolveItemAction('');
			} )
			->setURICreator( function( $id ) {
				return $this->URICreator(id: $id);
			} );
	}
	
	
	public function initAction_delete() : void
	{
		if(!$this->getModuleACLAction('delete')) {
			$this->addProhibitedAction('delete');
			return;
		}
		
		$this->addAction( 'delete', $this->getModuleACLAction('delete') )
			->setResolver( function() {
				return $this->resolveItemAction('delete');
			} )
			->setURICreator( function( $id ) {
				return $this->URICreator( action: 'delete', id: $id );
			} );
	}
	
	
}