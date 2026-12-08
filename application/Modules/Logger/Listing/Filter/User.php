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


class Listing_Filter_User extends Admin_CRUD_Listing_Filter_Common {

	public const KEY = 'user';

	protected string $user_id = '';

	
	public function catchParams(): void
	{
		$this->user_id = Http_Request::GET()->getString( 'user_id' );
		$this->listing->setParam( 'user_id', $this->user_id );
	}

	public function catchForm( Form $form ): void
	{
		$value = $form->field( 'user_id' )->getValue();

		$this->user_id = $value;
		$this->listing->setParam( 'user_id', $value );
	}

	public function generateFormFields( Form $form ): void
	{
		$field = new Form_Field_Input( 'user_id', 'User ID:' );
		$field->setDefaultValue( $this->user_id );

		$this->addFormField( $field );
	}

	public function generateWhere(): void
	{
		if( $this->user_id ) {
			$this->listing->addFilterWhere( [
				'user_id' => $this->user_id,
			] );
		}
	}
	
	public function isActive(): bool
	{
		return (bool)$this->user_id;
	}
}