<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Files\Admin;

use Jet\Form;
use Jet\Form_Field_Search;
use Jet\Logger;
use Jet\MVC_Controller_Router_CRUD;
use JetApplicationModule\Content\Files\Entity\Directory;
use JetApplicationModule\Content\Files\Entity\Directory_File;

use Jet\AJAX;
use Jet\Form_Field_File;
use Jet\MVC_Controller_Default;
use Jet\Http_Headers;
use Jet\Http_Request;
use Jet\Tr;
use Jet\Navigation_Breadcrumb;
use Jet\UI_messages;
use Jet\Locale;
use Jet\IO_File;


/**
 *
 */
class Controller_Main extends MVC_Controller_Default
{

	protected ?MVC_Controller_Router_CRUD $router = null;
	protected ?Directory $directory = null;


	/**
	 *
	 * @return MVC_Controller_Router_CRUD
	 */
	public function getControllerRouter(): MVC_Controller_Router_CRUD
	{
		if( !$this->router ) {
			$this->router = new MVC_Controller_Router_CRUD(
				controller: $this,
				item_catcher: function( $id ) : bool {
					return (bool)($this->directory = Directory::get( $id ));
				},
				actions_map: [
					'listing' => Main::ACTION_GET_DIRECTORY,
					'view'    => Main::ACTION_GET_DIRECTORY,
					'add'     => Main::ACTION_ADD_DIRECTORY,
					'edit'    => Main::ACTION_UPDATE_DIRECTORY,
					'delete'  => Main::ACTION_DELETE_DIRECTORY,
					'file_upload' => Main::ACTION_ADD_FILE,
					'file_delete' => Main::ACTION_DELETE_FILE,
					'get_file_meta_data' => Main::ACTION_GET_DIRECTORY,
				]
			);

			$GET = Http_Request::GET();
			$id = $GET->getString( 'id' );
			$action = $GET->getString( 'action' );

			$this->router->getAction( 'add' )
				->setResolver( function() use ( $action, $id ) {
					if( $action != 'add' ) {
						return false;
					}

					$this->directory = Directory::get( $id );

					return true;
				} )
				->setURICreator( function( $id ) {
					return Http_Request::currentURI( [
						'action' => 'add',
						'id'     => $id
					] );
				} );

			$this->router->addAction( 'file_upload' )
				->setResolver( function() {
					return $this->router->resolveItemAction('file_upload');
				} )
				->setURICreator( function( $directory_id ) {
					return Http_Request::currentURI( [
						'action' => 'file_upload'
					] );
				} );

			$this->router->addAction( 'file_delete' )
				->setResolver( function() {
					return $this->router->resolveItemAction('file_delete');
				} )
				->setURICreator( function() {
					return Http_Request::currentURI( [
						'action' => 'file_delete'
					] );
				} );

		}

		return $this->router;
	}
	
	protected function _setBreadcrumbNavigation( ?Directory $directory = null, string $current_label = '' ): void
	{
		if( $directory ) {

			foreach( $directory->getPath() as $directory ) {
				Navigation_Breadcrumb::addURL(
					$directory->getTitle(),
					/** @phpstan-ignore argument.type */
					$this->getControllerRouter()->action( 'edit' )->URI( $directory->getId() )
				);
			}
		}

		if( $current_label ) {
			Navigation_Breadcrumb::addURL( $current_label );
		}
	}

	public function _initDirectories(): string
	{

		$search = Http_Request::GET()->getString( 'search' );

		if( $search ) {
			$this->view->setVar( 'directories', Directory::search( $search ) );

		} else {
			$this->view->setVar( 'directories', Directory::getTree() );
		}
		
		$search_field = new Form_Field_Search('search', '');
		$search_field->setDefaultValue($search);
		
		$search_form = new Form('search', [
			$search_field
		]);

		$this->view->setVar( 'search_form', $search_form );
		$this->view->setVar( 'search', $search );
		
		$this->module->requireModuleCSS('main.css');
		$this->module->requireModuleJavascript('main.js');

		return $search;
	}

	public function listing_Action(): void
	{

		$this->_setBreadcrumbNavigation( $this->directory );

		$this->_initDirectories();

		$this->view->setVar( 'selected_id', '' );


		$this->output( 'default' );
	}

	public function add_Action(): void
	{

		$parent_id = $this->directory ? $this->directory->getId() : '';

		$this->_setBreadcrumbNavigation( Directory::get( $parent_id ), Tr::_( 'Create a new directory' ) );

		$this->_initDirectories();


		$directory = new Directory();
		$directory->setParentId( $parent_id );

		$edit_form = $directory->getAddForm();

		if( $directory->catchAddForm() ) {
			$directory->save();

			Logger::success(
				event: 'directory_created',
				event_message: 'Directory created',
				context_object_id: $directory->getId(),
				context_object_name: $directory->getTitle(),
				context_object_data: $directory
			);

			UI_messages::success(
				Tr::_( 'Directory <b>%TITLE%</b> has been created', ['TITLE' => $directory->getTitle()] )
			);

			Http_Headers::reload( ['id' => $directory->getId()], ['action'] );
		}

		$this->view->setVar( 'directory', $directory );
		$this->view->setVar( 'edit_form', $edit_form );
		$this->view->setVar( 'selected_id', $parent_id );

		$this->output( 'add' );

	}
	
	public function edit_Action(): void
	{
		$directory = $this->directory;

		$this->_setBreadcrumbNavigation( $directory );

		$this->_initDirectories();

		$edit_form = $directory->getEditForm();

		if( $directory->catchEditForm() ) {
			$directory->save();

			Logger::success(
				event: 'directory_updated',
				event_message: 'Directory updated',
				context_object_id: $directory->getId(),
				context_object_name: $directory->getTitle(),
				context_object_data: $directory
			);

			UI_messages::success(
				Tr::_( 'Directory <b>%TITLE%</b> has been updated', ['TITLE' => $directory->getTitle()] )
			);

			Http_Headers::reload();
		}
		
		$sort_files = Http_Request::POST()->getRaw('sort_files');
		if($sort_files) {
			$file_ids = explode(',', $sort_files);
			$directory->sortFiles( $file_ids );
			AJAX::operationResponse(true);
		}

		$this->view->setVar( 'directory', $directory );
		$this->view->setVar( 'edit_form', $edit_form );
		$this->view->setVar( 'upload_form', $directory->getFileUploadForm() );
		$this->view->setVar( 'selected_id', $directory->getId() );

		$this->output( 'edit' );
	}

	
	public function view_Action(): void
	{
		$directory = $this->directory;

		$this->_setBreadcrumbNavigation( $directory );
		$this->_initDirectories();

		$edit_form = $directory->getEditForm();
		$edit_form->setIsReadonly();

		$this->view->setVar( 'directory', $directory );
		$this->view->setVar( 'edit_form', $edit_form );
		$this->view->setVar( 'selected_id', $directory->getId() );

		$this->output( 'edit' );

	}
	
	public function delete_Action(): void
	{
		$directory = $this->directory;
		$this->_setBreadcrumbNavigation( $directory );
		$this->_initDirectories();

		$this->view->setVar('directory', $directory);
		$parent_id = $directory->getParentId();
		
		if( Http_Request::POST()->getString( 'delete' ) == 'yes' ) {
			$directory->delete();
			
			Logger::success(
				event: 'directory_deleted',
				event_message: 'Directory deleted',
				context_object_id: $directory->getId(),
				context_object_name: $directory->getTitle(),
				context_object_data: $directory
			);
			
			UI_messages::warning(
				Tr::_( 'Directory <b>%TITLE%</b> has been deleted', ['TITLE' => $directory->getTitle()] )
			);
			
			Http_Headers::reload( ['id' => $parent_id], ['action'] );
		}
		
		$this->view->setVar( 'directory', $directory );
		$this->view->setVar( 'selected_id', $directory->getId() );
		
		$this->output( 'delete' );
		
	}


	public function file_upload_Action(): void
	{
		$directory = $this->directory;

		$upload_form = $directory->getFileUploadForm();

		$ok = false;

		$result_message = '';

		if( ($files = $directory->catchFileUploadForm()) ) {

			$ids = [];
			$names = [];
			foreach( $files as $f ) {
				$ids[] = $f->getId();
				$names[] = $f->getFileName();
			}

			$result_message .= UI_messages::createSuccess( Tr::_( 'File %FILE_NAME% uploaded ....', ['FILE_NAME' => implode( ', ', $names )] ) );

			Logger::success(
				event: 'file_uploaded',
				event_message: 'file uploaded',
				context_object_id: implode( ', ', $ids ),
				context_object_name: implode( ', ', $names )
			);

			$ok = true;
		} else {
			if( Http_Request::postMaxSizeExceeded() ) {
				$error_message = 'You are uploading too large files<br/>'
					. '<br/>'
					. 'The maximum size of one uploaded file is: <b>%max_upload_size%</b><br/>'
					. 'The maximum number of uploaded files is: <b>%max_file_uploads%</b><br/>';

				$result_message .= UI_messages::createDanger( Tr::_( $error_message, [
					'max_upload_size'  => Locale::size( IO_File::getMaxUploadSize() ),
					'max_file_uploads' => Locale::int( IO_File::getMaxFileUploads() )
				] ) );
			}
		}

		/**
		 * @var Form_Field_File $files_field
		 */
		$files_field = $upload_form->field( 'file' );

		foreach( $files_field->getProblematicFiles() as $file ):
			foreach( $file->getErrors() as $code => $error_message ):
				$result_message .= UI_messages::createDanger( $error_message );
			endforeach;
		endforeach;

		$this->view->setVar( 'directory', $directory );
		$this->view->setVar( 'edit_form', $directory->getEditForm() );
		$this->view->setVar( 'upload_form', $upload_form );

		$this->_initDirectories();
		
		AJAX::operationResponse(
			$ok,
			[
				'files'                => $this->view->render( 'directory/files' ),
				'system-messages-area' => $result_message
			] );

	}


	public function file_delete_Action(): void
	{
		$directory = $this->directory;


		$POST = Http_Request::POST();
		
		$result_message = '';
		
		
		$file_ids = explode(',', $POST->getString('file_ids'));
		
		foreach( $file_ids as $file_id ) {
			
			$file = Directory_File::get( $file_id );
			if( !$file ) {
				continue;
			}
			
			$file->delete();
			
			$result_message .= UI_messages::createWarning(
				Tr::_( 'File <b>%TITLE%</b> has been deleted', ['TITLE' => $file->getFileName()] )
			);
			
			
			Logger::success(
				event: 'file_deleted',
				event_message: 'File deleted',
				context_object_id: $file->getId(),
				context_object_name: $file->getFileName(),
				context_object_data: $file
			);
		}
		
		$directory->resetFileSort();
		
		$this->view->setVar( 'directory', $directory );
		$this->view->setVar( 'edit_form', $directory->getEditForm() );
		
		AJAX::operationResponse(
			true,
			[
				'files'                => $this->view->render( 'directory/files' ),
				'system-messages-area' => $result_message
			] );
		
	}
}
