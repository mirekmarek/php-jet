<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\InfoBoxes\REST;

use Jet\Logger;
use JetApplicationModule\Content\InfoBoxes\Entity\InfoBox;

use Jet\MVC_Controller_REST;
use Jet\MVC_Controller_REST_Router;

/**
 *
 */
class Controller_Main extends MVC_Controller_REST
{

	/**
	 * @var ?InfoBox
	 */
	protected ?InfoBox $info_box = null;

	/**
	 * @return MVC_Controller_REST_Router
	 */
	public function getControllerRouter(): MVC_Controller_REST_Router
	{
		$router = new MVC_Controller_REST_Router(
			$this,
			[
				'get'    => Main::ACTION_GET,
				'list'   => Main::ACTION_GET,
				'add'    => Main::ACTION_ADD,
				'update' => Main::ACTION_UPDATE,
				'delete' => Main::ACTION_DELETE,
			]
		);

		$router
			->setPreparer( function( $path ) {
				if(
					($id = $path) &&
					!($this->info_box = InfoBox::get( $id ))
				) {
					$this->responseUnknownItem( $id );
					return false;
				}

				return true;
			} )
			->setResolverGet( function() {
				return $this->info_box ? 'get' : 'list';
			} )
			->setResolverPost( function() {
				if( $this->info_box ) {
					return false;
				}
				return 'add';
			} )
			->setResolverPut( function() {
				if( !$this->info_box ) {
					return false;
				}
				return 'update';
			} )
			->setResolverDelete( function() {
				if( !$this->info_box ) {
					return false;
				}
				return 'delete';
			} );

		return $router;
	}

	/**
	 *
	 */
	public function get_Action(): void
	{
		$this->responseData( $this->info_box );
	}

	/**
	 *
	 */
	public function list_Action(): void
	{
		$this->responseData(
			$this->handleDataPagination(
				$this->handleOrderBy(
					InfoBox::getList(),
					[
						'title'     => 'info_box_localized.title',
						'date_time' => 'info_box_localized.date_time'
					]
				)
			)
		);
	}

	/**
	 *
	 */
	public function add_Action(): void
	{
		$info_box = new InfoBox();
		$info_box->initLocalized();

		$form = $info_box->getEditForm();

		$data = $this->getRequestData();

		$form->catchInput( $data, true );

		if( $form->validate() ) {
			$form->catchFieldValues();

			$info_box->save();

			Logger::success(
				event: 'info_box_created',
				event_message: 'Info Box created',
				context_object_id: $info_box->getId(),
				context_object_name: $info_box->getTitle(),
				context_object_data: $info_box
			);

			$this->responseData( $info_box );
		} else {
			$this->responseValidationError( $form->getValidationErrors() );
		}

	}

	/**
	 *
	 */
	public function update_Action(): void
	{
		$info_box = $this->info_box;

		$form = $info_box->getEditForm();

		$form->catchInput( $this->getRequestData(), true );

		if( $form->validate() ) {

			$form->catchFieldValues();

			$info_box->save();

			Logger::success(
				event: 'info_box_updated',
				event_message: 'Info Box updated',
				context_object_id: $info_box->getId(),
				context_object_name: $info_box->getTitle(),
				context_object_data: $info_box
			);

			$this->responseData( $info_box );
		} else {
			$this->responseValidationError( $form->getValidationErrors() );
		}

	}

	/**
	 *
	 */
	public function delete_Action(): void
	{
		$info_box = $this->info_box;

		$info_box->delete();

		Logger::success(
			event: 'info_box_deleted',
			event_message: 'Info Box deleted',
			context_object_id: $info_box->getId(),
			context_object_name: $info_box->getTitle(),
			context_object_data: $info_box
		);

		$this->responseOK();

	}
}