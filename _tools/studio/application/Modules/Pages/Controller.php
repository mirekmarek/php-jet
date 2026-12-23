<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetStudioModule\Pages;

use Jet\AJAX;
use Jet\Factory_MVC;
use Jet\Http_Headers;
use Jet\Http_Request;
use Jet\MVC_Cache;
use Jet\MVC_Layout;
use Jet\MVC_Page;
use Jet\MVC_Page_Content;
use Jet\MVC_Page_Content_Interface;
use Jet\Tr;
use Jet\UI;
use Jet\UI_messages;
use JetStudio\JetStudio;
use JetStudio\JetStudio_Module_Controller;
use Throwable;

class Controller extends JetStudio_Module_Controller {
	
	protected function resolve() : string
	{
		if( !Main::getCurrentPage() ):
			
			return Http_Request::GET()->getString(
				'pages_action',
				default_value: 'dashboard',
				valid_values: [
					'dashboard',
					'generate_id',
				]
			);
		endif;
		
		$tabs = UI::tabs(
			[
				'edit_main'     => Tr::_( 'Main settings' ),
				'edit_content'  => Tr::_( 'Content' ),
			],
			function( $tab_id ) {
				return Http_Request::currentURI( ['pages_action' => $tab_id] );
			},
			Http_Request::GET()->getString('pages_action')
		);
		
		$this->view->setVar('tabs', $tabs);
		
		
		$action = Http_Request::GET()->getString(
			'pages_action',
			default_value: 'edit_main',
			valid_values: [
				'add',
				'edit_main',
				'edit_content',
				'content_delete',
				'content_add',
				'generate_id',
				'get_module_controller_actions',
				'get_module_controllers',
				'page_delete',
				'default'
			]
		);
		
		
		return $action;
	}
	
	
	public function dashboard_Action() : void
	{
		$this->output('dashboard');
	}
	
	
	public function add_Action() : void
	{
		$form = Page::getCreateForm();
		$ok = false;
		$data = [];
		
		if( ($new_page = Page::catchCreateForm()) ) {
			
			$ok = true;
			try {
				$new_page->saveDataFile();
			} catch( Throwable $e ) {
				$ok = false;
				JetStudio::handleError( $e );
			}
			
			if( $ok ) {
				
				UI_messages::success(
					Tr::_( 'Page <strong>%key%</strong> has been created', [
						'key' => $new_page->getName()
					] )
				);
				
				$data = [
					'new_page_id' => $new_page->getId()
				];
			} else {
				Page::getCreateForm()->setCommonMessage( implode('', UI_messages::get()) );
			}
			
		}
		
		AJAX::operationResponse(
			$ok,
			[
				$form->getId() . '_form_area' => $this->view->render( 'page/create/form' )
			],
			$data
		);
	}
	
	
	public function edit_main_Action() : void
	{
		$current = Main::getCurrentPage();
		$form  = $current->getPropertiesEditForm();
		
		if($form->catchInput()) {
			if( $current->catchPropertiesEditForm() ) {
				if( Main::savePage() ) {
					UI_messages::success( Tr::_( 'Saved ...' ) );
				}
				
				Http_Headers::reload();
				
			} else {
				UI_messages::danger(
					Tr::_( 'There are some problems ... Please check the form.' )
				);
				
			}
		}
		
		$this->view->setVar('what', 'main');
		$this->output('main');
	}
	
	public function edit_content_Action() : void
	{
		switch(Main::getCurrentPage()->getContentType()) {
			case MVC_Page::CONTENT_TYPE_STATIC:
				$this->edit_content_static_Action();
			break;
			case MVC_Page::CONTENT_TYPE_CALLBACK:
				$this->edit_content_callback_Action();
			break;
			case MVC_Page::CONTENT_TYPE_SET_OF_CONTENT:
				$this->edit_content_set_of_content_Action();
				break;
		}
	}
	
	public function edit_content_static_Action() : void
	{
		$page = Main::getCurrentPage();
		
		if($page->catchStaticOutputEditForm()) {
			if( Main::savePage() ) {
				UI_messages::success( Tr::_( 'Saved ...' ) );
			}
			
			Http_Headers::reload();
		}
		
		$this->view->setVar('form', $page->getStaticOutputEditForm());
		$this->view->setVar('what', 'content');
		$this->output('main');
	}
	
	public function edit_content_callback_Action() : void
	{
		$page = Main::getCurrentPage();
		
		if($page->catchCallbackEditForm()) {
			if( Main::savePage() ) {
				UI_messages::success( Tr::_( 'Saved ...' ) );
			}
			
			Http_Headers::reload();
		}
		
		$this->view->setVar('form', $page->getCallbackEditForm());
		$this->view->setVar('what', 'content');
		$this->output('main');
	}
	
	public function edit_content_set_of_content_Action() : void
	{
		$GET = Http_Request::GET();
		
		$page = Main::getCurrentPage();
		
		if($GET->exists('delete_content')) {
			$delete_content_index = $GET->getInt('delete_content');
			
			foreach($page->getContent() as $index=>$content) {
				if($index==$delete_content_index) {
					$page->removeContent( $delete_content_index );
					
					if( Main::savePage() ) {
						UI_messages::success( Tr::_( 'Saved ...' ) );
					}
					
					Http_Headers::reload( unset_GET_params: ['delete_content', 'edit_content']);

				}
			}
			
		}
		
		$add_content_type = $GET->getString('add_content', valid_values: [
			MVC_Page_Content::TYPE_MODULE,
			MVC_Page_Content::TYPE_STATIC,
			MVC_Page_Content::TYPE_CALLBACK,
			MVC_Page_Content::TYPE_CLASS,
		]);
		if($add_content_type) {
			$new_content = Factory_MVC::getPageContentInstance();
			$new_content->setContentType( $add_content_type );
			$new_content->setOutputPosition( 999999 );
			$new_content->setOutputPosition( MVC_Layout::DEFAULT_OUTPUT_POSITION );
			$page->addContent( $new_content );
			$index = count( $page->getContent() )-1;
			
			
			if( Main::savePage() ) {
				UI_messages::success( Tr::_( 'Saved ...' ) );
			}
			
			Http_Headers::reload(set_GET_params: ['edit_content'=>$index], unset_GET_params: ['add_content']);
			
		}
		
		
		$edit_content = null;

		$edit_content_index = $GET->getInt('edit_content', 0);
		foreach($page->getContent() as $index=>$content) {
			if($index==$edit_content_index) {
				$edit_content = $content;
				break;
			}
		}

		
		if( $edit_content ) {
			/**
			 * @var MVC_Page_Content_Interface $edit_content
			 */
			if($edit_content->catchEditForm()) {
				if( Main::savePage() ) {
					UI_messages::success( Tr::_( 'Saved ...' ) );
				}
				
				Http_Headers::reload();
			}
			
			$form = $edit_content->getEditForm();
			$this->view->setVar('edit_content_index', $edit_content_index);
			$this->view->setVar('edit_content', $edit_content);
			$this->view->setVar('form', $form);
		}
		
		
		$this->view->setVar('what', 'content');
		$this->output('main');
		
	}
	
	public function page_delete_Action() : void
	{
		$ok = true;
		try {
			Main::getCurrentPage()->delete();
		} catch(Throwable $e) {
			JetStudio::handleError( $e );
			$ok = false;
		}
		
		if($ok) {
			MVC_Cache::reset();
			Http_Headers::movedTemporary(
				Main::getActionUrl('edit_main', custom_page_id: Main::getCurrentPage()->getParent()->getId() )
			);
		}
	}
	
	
	public function generate_id_Action() : void
	{
		$name = Http_Request::GET()->getString( 'name' );
		
		$id = JetStudio::generateIdentifier( $name, function( $id ) {
			return Main::exists( $id );
		} );
		
		AJAX::commonResponse(
			[
				'id' => $id
			]
		);
	}
	
	public function get_module_controller_actions_Action() : void
	{
		$GET = Http_Request::GET();
		
		$module_name = $GET->getString( 'module' );
		$controller = $GET->getString( 'controller' );
		
		
		AJAX::commonResponse(
			[
				'actions' => Page::getModuleControllerActions( $module_name, $controller )
			]
		);
	}
	
	public function get_module_controllers_Action() : void
	{
		$GET = Http_Request::GET();
		
		$default_controller = '';
		$actions = [];
		$module_name = $GET->getString( 'module' );
		
		$controllers = Page::getModuleControllers( $module_name );
		
		foreach( $controllers as $default_controller ) {
			$actions = Page::getModuleControllerActions( $module_name, $default_controller );
			break;
		}
		
		AJAX::commonResponse(
			[
				'controllers'        => $controllers,
				'default_controller' => $default_controller,
				'actions'            => $actions
			]
		);
		
	}
}