<?php

/**
 *
 * @copyright Copyright (c) 2011-2022 Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


/**
 *
 */
abstract class DataListing_Filter_OptionSelect extends DataListing_Filter {
	
	
	protected string $selected_value = '';
	
	abstract public function getParamName() : string;
	
	abstract public function getFormFieldLabel() : string;
	
	abstract protected function setFieldSelectOptions( Form_Field_Select $field ) : void;
	
	public function catchParams(): void
	{
		$this->selected_value = Http_Request::GET()->getString( $this->getParamName() );
		$this->listing->setParam( $this->getParamName(), $this->selected_value );
	}
	
	public function generateFormFields( Form $form ): void
	{
		$field = new Form_Field_Select( $this->getParamName(), $this->getFormFieldLabel() );
		$field->setDefaultValue( $this->selected_value );
		
		$field->setErrorMessages( [
			Form_Field::ERROR_CODE_INVALID_VALUE => ' '
		] );
		
		$this->setFieldSelectOptions( $field );
		
		$this->addFormField( $field );
	}
	
	public function catchForm( Form $form ): void
	{
		$this->selected_value = $form->field( $this->getParamName() )->getValue();
		$this->listing->setParam( $this->getParamName(), $this->selected_value );
	}
	
	
	public function isActive(): bool
	{
		return $this->selected_value!=='';
	}
	
}