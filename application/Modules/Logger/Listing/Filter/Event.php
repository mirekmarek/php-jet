<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Logger;

use Jet\Form;
use Jet\Form_Field_Input;
use Jet\Http_Request;
use JetApplication\Admin_CRUD_Listing_Filter_Common;

class Listing_Filter_Event extends Admin_CRUD_Listing_Filter_Common {

	public const KEY = 'event';

	protected string $event = '';

	public function catchParams(): void
	{
		$this->event = Http_Request::GET()->getString( 'event' );
		$this->listing->setParam( 'event', $this->event );
	}

	public function catchForm( Form $form ): void
	{
		$this->event = $form->field( 'event' )->getValue();
		$this->listing->setParam( 'event', $this->event );
	}

	public function generateFormFields( Form $form ): void
	{
		$field = new Form_Field_Input( 'event', 'Event:' );
		$field->setDefaultValue( $this->event );

		$this->addFormField( $field );
	}

	public function generateWhere(): void
	{
		if( $this->event ) {
			$this->listing->addFilterWhere( [
				'event' => $this->event,
			] );
		}
	}
	
	public function isActive(): bool
	{
		return $this->event!=='';
	}
}