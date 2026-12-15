<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Images\Admin;

use Jet\Form;
use Jet\Form_Field_Search;
use Jet\Logger;
use Jet\MVC_Controller_Router_CRUD;
use JetApplicationModule\Content\Images\Entity\Gallery;
use JetApplicationModule\Content\Images\Entity\Gallery_Image;

use Jet\AJAX;
use Jet\Form_Field_FileImage;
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
	protected ?Gallery $gallery = null;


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
					return (bool)($this->gallery = Gallery::get( $id ));
				},
				actions_map: [
					'listing'             => Main::ACTION_GET_GALLERY,
					'get_image_meta_data' => Main::ACTION_GET_GALLERY,
					'view'                => Main::ACTION_GET_GALLERY,
					'add'                 => Main::ACTION_ADD_GALLERY,
					'edit'                => Main::ACTION_UPDATE_GALLERY,
					'delete'              => Main::ACTION_DELETE_GALLERY,
					'image_upload'        => Main::ACTION_ADD_IMAGE,
					'image_delete'        => Main::ACTION_DELETE_IMAGE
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

					$this->gallery = Gallery::get( $id );

					return true;
				} )
				->setURICreator( function( $id ) {
					return Http_Request::currentURI( [
						'action' => 'add',
						'id'     => $id
					] );
				} );

			$this->router->addAction( 'image_upload' )
				->setResolver( function() {
					return $this->router->resolveItemAction('image_upload');
				} )
				->setURICreator( function( $gallery_id ) {
					return Http_Request::currentURI( [
						'action' => 'image_upload'
					] );
				} );

			$this->router->addAction( 'image_delete' )
				->setResolver( function() {
					return $this->router->resolveItemAction('image_delete');
				} )
				->setURICreator( function() {
					return Http_Request::currentURI( [
						'action' => 'image_delete'
					] );
				} );

		}

		return $this->router;
	}
	
	protected function _setBreadcrumbNavigation( ?Gallery $gallery = null, string $current_label = '' ): void
	{
		if( $gallery ) {

			foreach( $gallery->getPath() as $gallery ) {
				Navigation_Breadcrumb::addURL(
					$gallery->getTitle(),
					/** @phpstan-ignore argument.type */
					$this->getControllerRouter()->action( 'edit' )->URI( $gallery->getId() )
				);
			}
		}

		if( $current_label ) {
			Navigation_Breadcrumb::addURL( $current_label );
		}
	}

	public function _initGalleries(): string
	{

		$search = Http_Request::GET()->getString( 'search' );

		if( $search ) {
			$this->view->setVar( 'galleries', Gallery::search( $search ) );

		} else {
			$this->view->setVar( 'galleries', Gallery::getTree() );
		}
		
		$search_field = new Form_Field_Search('search', '');
		$search_field->setDefaultValue($search);
		
		$search_form = new Form('search', [
			$search_field
		]);

		$this->view->setVar( 'search_form', $search_form );
		$this->view->setVar( 'search', $search );
		
		$this->module->requireModuleJavascript('main.js');
		$this->module->requireModuleCSS('main.css');

		return $search;
	}

	public function listing_Action(): void
	{

		$this->_setBreadcrumbNavigation( $this->gallery );

		$this->_initGalleries();

		$this->view->setVar( 'selected_id', '' );


		$this->output( 'default' );
	}

	public function add_Action(): void
	{

		$parent_id = $this->gallery ? $this->gallery->getId() : '';

		$this->_setBreadcrumbNavigation( Gallery::get( $parent_id ), Tr::_( 'Create a new gallery' ) );

		$this->_initGalleries();


		$gallery = new Gallery();
		$gallery->setParentId( $parent_id );

		$edit_form = $gallery->getAddForm();

		if( $gallery->catchAddForm() ) {
			$gallery->save();

			Logger::success(
				event: 'gallery_created',
				event_message: 'Gallery created',
				context_object_id: $gallery->getId(),
				context_object_name: $gallery->getTitle(),
				context_object_data: $gallery
			);

			UI_messages::success(
				Tr::_( 'Gallery <b>%TITLE%</b> has been created', ['TITLE' => $gallery->getTitle()] )
			);

			Http_Headers::reload( ['id' => $gallery->getId()], ['action'] );
		}

		$this->view->setVar( 'gallery', $gallery );
		$this->view->setVar( 'edit_form', $edit_form );
		$this->view->setVar( 'selected_id', $parent_id );

		$this->output( 'add' );

	}
	
	public function edit_Action(): void
	{
		$gallery = $this->gallery;

		$this->_setBreadcrumbNavigation( $gallery );

		$this->_initGalleries();

		$edit_form = $gallery->getEditForm();

		if( $gallery->catchEditForm() ) {
			$gallery->save();

			Logger::success(
				event: 'gallery_updated',
				event_message: 'Gallery updated',
				context_object_id: $gallery->getId(),
				context_object_name: $gallery->getTitle(),
				context_object_data: $gallery
			);

			UI_messages::success(
				Tr::_( 'Gallery <b>%TITLE%</b> has been updated', ['TITLE' => $gallery->getTitle()] )
			);

			Http_Headers::reload();
		}
		
		$sort_images = Http_Request::POST()->getRaw('sort_images');
		if($sort_images) {
			$image_ids = explode(',', $sort_images);
			$gallery->sortImages( $image_ids );
			AJAX::operationResponse(true);
		}

		$this->view->setVar( 'gallery', $gallery );
		$this->view->setVar( 'edit_form', $edit_form );
		$this->view->setVar( 'upload_form', $gallery->getImageUploadForm() );
		$this->view->setVar( 'selected_id', $gallery->getId() );

		$this->output( 'edit' );
	}

	
	public function view_Action(): void
	{
		$gallery = $this->gallery;

		$this->_setBreadcrumbNavigation( $gallery );
		$this->_initGalleries();

		$edit_form = $gallery->getEditForm();
		$edit_form->setIsReadonly();

		$this->view->setVar( 'gallery', $gallery );
		$this->view->setVar( 'edit_form', $edit_form );
		$this->view->setVar( 'selected_id', $gallery->getId() );

		$this->output( 'edit' );

	}
	
	public function delete_Action(): void
	{
		$gallery = $this->gallery;
		$this->_setBreadcrumbNavigation( $gallery );
		$this->_initGalleries();

		$this->view->setVar('gallery', $gallery);
		$parent_id = $gallery->getParentId();
		
		if( Http_Request::POST()->getString( 'delete' ) == 'yes' ) {
			$gallery->delete();
			
			Logger::success(
				event: 'gallery_deleted',
				event_message: 'Gallery deleted',
				context_object_id: $gallery->getId(),
				context_object_name: $gallery->getTitle(),
				context_object_data: $gallery
			);
			
			UI_messages::warning(
				Tr::_( 'Gallery <b>%TITLE%</b> has been deleted', ['TITLE' => $gallery->getTitle()] )
			);
			
			Http_Headers::reload( ['id' => $parent_id], ['action'] );
		}
		
		$this->view->setVar( 'gallery', $gallery );
		$this->view->setVar( 'selected_id', $gallery->getId() );
		
		$this->output( 'delete' );
		
	}


	public function image_upload_Action(): void
	{
		$gallery = $this->gallery;

		$upload_form = $gallery->getImageUploadForm();

		$ok = false;

		$result_message = '';

		if( ($images = $gallery->catchImageUploadForm()) ) {

			$ids = [];
			$names = [];
			foreach( $images as $i ) {
				$ids[] = $i->getId();
				$names[] = $i->getFileName();
			}

			$result_message .= UI_messages::createSuccess( Tr::_( 'Image %FILE_NAME% uploaded ....', ['FILE_NAME' => implode( ', ', $names )] ) );

			Logger::success(
				event: 'image_uploaded',
				event_message: 'image uploaded',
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
		 * @var Form_Field_FileImage $files_field
		 */
		$files_field = $upload_form->field( 'file' );

		foreach( $files_field->getProblematicFiles() as $file ):
			foreach( $file->getErrors() as $code => $error_message ):
				$result_message .= UI_messages::createDanger( $error_message );
			endforeach;
		endforeach;

		$this->view->setVar( 'gallery', $gallery );
		$this->view->setVar( 'edit_form', $gallery->getEditForm() );
		$this->view->setVar( 'upload_form', $upload_form );

		$this->_initGalleries();
		
		AJAX::operationResponse(
			$ok,
			[
				'images'               => $this->view->render( 'gallery/images' ),
				'system-messages-area' => $result_message
			] );

	}


	public function image_delete_Action(): void
	{
		$gallery = $this->gallery;


		$POST = Http_Request::POST();
		
		$result_message = '';
		
		
		$image_ids = explode(',', $POST->getString('image_ids'));
		
		foreach( $image_ids as $image_id ) {
			
			$image = Gallery_Image::get( $image_id );
			if( !$image ) {
				continue;
			}
			
			$image->delete();
			
			$result_message .= UI_messages::createWarning(
				Tr::_( 'Image <b>%TITLE%</b> has been deleted', ['TITLE' => $image->getFileName()] )
			);
			
			
			Logger::success(
				event: 'image_deleted',
				event_message: 'Image deleted',
				context_object_id: $image->getId(),
				context_object_name: $image->getFileName(),
				context_object_data: $image
			);
		}
		
		$gallery->resetImageSort();
		
		$this->view->setVar( 'gallery', $gallery );
		$this->view->setVar( 'edit_form', $gallery->getEditForm() );
		
		AJAX::operationResponse(
			true,
			[
				'images'              => $this->view->render( 'gallery/images' ),
				'system-messages-area' => $result_message
			] );
		
	}
}