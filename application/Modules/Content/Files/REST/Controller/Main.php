<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Files\REST;

use Jet\Http_Request;
use Jet\Logger;
use Jet\MVC_Controller_REST;
use Jet\MVC_Controller_REST_Router;
use JetApplicationModule\Content\Files\Entity\Directory;
use JetApplicationModule\Content\Files\Entity\Directory_File;

/**
 *
 */
class Controller_Main extends MVC_Controller_REST
{

	/**
	 * @var ?Directory
	 */
	protected ?Directory $directory = null;

	/**
	 * @var string
	 */
	protected string $sub_object = '';

	/**
	 * @var ?Directory_File
	 */
	protected ?Directory_File $file = null;

	/**
	 * @return MVC_Controller_REST_Router
	 */
	public function getControllerRouter(): MVC_Controller_REST_Router
	{
		$router = new MVC_Controller_REST_Router(
			$this,
			[
				'get_directories'  => Main::ACTION_GET_DIRECTORY,
				'get_directory'    => Main::ACTION_GET_DIRECTORY,
				'add_directory'    => Main::ACTION_ADD_DIRECTORY,
				'update_directory' => Main::ACTION_UPDATE_DIRECTORY,
				'delete_directory' => Main::ACTION_DELETE_DIRECTORY,

				'get_files'   => Main::ACTION_GET_DIRECTORY,
				'get_file'    => Main::ACTION_GET_DIRECTORY,
				'add_file'    => Main::ACTION_ADD_FILE,
				'delete_file' => Main::ACTION_DELETE_FILE,
			]
		);

		$router
			->setPreparer( function( $path ) {
				if( !$path ) {
					return true;
				}

				$path_fragments = explode( '/', $path );

				$directory_id = array_shift( $path_fragments );
				$this->directory = Directory::get( $directory_id );

				if( !$this->directory ) {
					$this->responseUnknownItem( $directory_id );
					return false;
				}

				if( !$path_fragments ) {
					return true;
				}

				$this->sub_object = array_shift( $path_fragments );
				if( $this->sub_object != 'file' ) {
					return false;
				}

				if( !$path_fragments ) {
					return true;
				}

				$file_id = array_shift( $path_fragments );
				if( $path_fragments ) {
					return false;
				}

				$this->file = Directory_File::get( $file_id );
				if( !$this->file ) {
					$this->responseUnknownItem( $file_id );

					return false;
				}

				if( $this->file->getDirectoryId() != $this->directory->getId() ) {
					$this->responseUnknownItem( $file_id );

					return false;
				}


				return true;
			} )
			->setResolverGet( function() {
				$controller_action = 'get_directories';
				if( $this->directory ) {
					$controller_action = 'get_directory';
				}

				if( $this->sub_object ) {
					$controller_action = 'get_files';
					if( $this->file ) {
						$controller_action = 'get_file';
					}
				}

				return $controller_action;
			} )
			->setResolverPost( function() {
				$controller_action = 'add_directory';

				if( $this->directory ) {
					if( !$this->sub_object ) {
						return false;
					}

					if( $this->file ) {
						return false;
					}

					$controller_action = 'add_file';
				}

				return $controller_action;
			} )
			->setResolverPut( function() {
				if( !$this->directory ) {
					return false;
				}

				if( $this->sub_object ) {
					return false;
				}

				return 'update_directory';
			} )
			->setResolverDelete( function() {
				if( !$this->directory ) {
					return false;
				}
				$controller_action = 'delete_directory';


				if( $this->sub_object ) {
					if( !$this->file ) {
						return false;
					}

					$controller_action = 'delete_file';
				}
				return $controller_action;
			} );

		return $router;
	}


	/**
	 *
	 */
	public function get_directories_Action(): void
	{
		if( Http_Request::GET()->exists( 'tree' ) ) {
			$this->responseData( Directory::getTree() );
		} else {
			$this->responseData(
				$this->handleDataPagination(
					$this->handleOrderBy(
						Directory::getList(),
						[
							'title' => 'internal_name'
						]
					)
				)
			);

		}
	}

	/**
	 *
	 */
	public function get_directory_Action(): void
	{
		$this->responseData( $this->directory );
	}

	/**
	 *
	 */
	public function add_directory_Action(): void
	{
		$directory = new Directory();

		$form = $directory->getAddForm();
		$form->catchInput( $this->getRequestData(), true );

		if( $form->validate() ) {
			$form->catchFieldValues();

			$directory->save();

			Logger::success(
				event: 'directory_created',
				event_message: 'Directory created',
				context_object_id: $directory->getId(),
				context_object_name: $directory->getTitle(),
				context_object_data: $directory
			);


			$this->responseData( $directory );
		} else {
			$this->responseValidationError( $form->getValidationErrors() );
		}

	}

	/**
	 *
	 */
	public function update_directory_Action(): void
	{
		$directory = $this->directory;

		$form = $directory->getEditForm();
		$form->catchInput( $this->getRequestData(), true );

		if( $form->validate() ) {
			$form->catchFieldValues();

			$directory->save();

			Logger::success(
				event: 'directory_updated',
				event_message: 'Directory updated',
				context_object_id: $directory->getId(),
				context_object_name: $directory->getTitle(),
				context_object_data: $directory
			);

			$this->responseData( $directory );
		} else {
			$this->responseValidationError( $form->getValidationErrors() );
		}
	}

	/**
	 *
	 */
	public function delete_directory_Action(): void
	{
		$directory = $this->directory;

		Logger::success(
			event: 'directory_deleted',
			event_message: 'Directory deleted',
			context_object_id: $directory->getId(),
			context_object_name: $directory->getTitle(),
			context_object_data: $directory
		);

		$directory->delete();

		$this->responseOK();

	}


	/**
	 *
	 */
	public function get_files_Action(): void
	{
		$directory = $this->directory;

		$list = Directory_File::getList( $directory->getId() );
		
		$this->responseData(
			$this->handleDataPagination(
				$this->handleOrderBy(
					$list,
					[
						'file_name' => 'file.file_name',
						'file_size' => 'file.file_size'
					]
				)

			)
		);

	}

	/**
	 *
	 */
	public function get_file_Action(): void
	{
		$this->responseData( $this->file );
	}


	/**
	 *
	 */
	public function add_file_Action(): void
	{
		$directory = $this->directory;

		$upload_form = $directory->getFileUploadForm();


		if( ($files = $directory->catchFileUploadForm( true )) ) {
			$ids = [];
			$names = [];
			foreach( $files as $f ) {
				$ids[] = $f->getId();
				$names[] = $f->getFileName();
			}


			Logger::success(
				event: 'file_uploaded',
				event_message: 'file uploaded',
				context_object_id: implode( ', ', $ids ),
				context_object_name: implode( ', ', $names )
			);

			$this->responseData( $files[0] );
		} else {
			$this->responseValidationError( $upload_form->getValidationErrors() );
		}
	}

	/**
	 *
	 */
	public function delete_file_Action(): void
	{
		$file = $this->file;

		$file->delete();

		Logger::success(
			event: 'file_deleted',
			event_message: 'File deleted',
			context_object_id: $file->getId(),
			context_object_name: $file->getFileName(),
			context_object_data: $file
		);

		$this->responseOK();
	}


}
