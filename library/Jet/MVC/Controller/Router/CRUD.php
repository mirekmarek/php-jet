<?php

namespace Jet;

use Closure;


class MVC_Controller_Router_CRUD extends MVC_Controller_Router
{
	/**
	 * @var array<string,string>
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
	 * @param array<string,string> $actions_map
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
	
	public function getModuleACLAction( string $controller_action ) : string
	{
		return $this->actions_map[$controller_action] ?? '';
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
	
	public function initAction_listing() : void
	{
		$this->setDefaultAction( 'listing', $this->getModuleACLAction('listing') )
			->setURICreator( function() {
				return $this->URICreator();
			} );
	}
	
	public function initAction_add() : void
	{
		if(!$this->getModuleACLAction('add')) {
			$this->addAction( 'add', '' )
				->setResolver( function() { return false;} )
				->setURICreator( function() {return false;} )
				->setResolver(function() {return false;});
			
		} else {
			$this->addAction( 'add', $this->getModuleACLAction('add') )
				->setResolver( function() {
					return ($this->action == 'add');
				} )
				->setURICreator( function() {
					return $this->URICreator(action: 'add');
				} );
		}
	}
	
	public function initAction_edit() : void
	{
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
			$this->addAction( 'delete', '' )
				->setResolver( function() { return false;} )
				->setURICreator( function( $id ) {return false;} )
				->setResolver(function() {return false;});
			
		} else {
			$this->addAction( 'delete', $this->getModuleACLAction('delete') )
				->setResolver( function() {
					return $this->resolveItemAction('delete');
				} )
				->setURICreator( function( $id ) {
					return $this->URICreator( action: 'delete', id: $id );
				} );
		}
	}
	
	
}