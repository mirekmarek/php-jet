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
abstract class DataListing_Filter_DateInterval extends DataListing_Filter {
	
	protected ?Data_DateTime $date_from = null;
	protected ?Data_DateTime $date_till = null;
	
	public function getFromParamName() : string
	{
		return 'date_from';
	}
	
	public function getFromFormFieldLabel() : string
	{
		return 'From:';
	}
	
	public function getTillParamName() : string
	{
		return 'date_till';
	}
	
	public function getTillFieldLabel() : string
	{
		return 'Till:';
	}
	
	protected function getDateTime( ?string $date ) : ?Data_DateTime {
		return Data_DateTime::catchDate( $date );
	}
	
	public function catchParams(): void
	{
		$this->date_from = $this->getDateTime(Http_Request::GET()->getString( $this->getFromParamName() ));
		$this->date_till = $this->getDateTime(Http_Request::GET()->getString( $this->getTillParamName() ));
		
		
		$this->listing->setParam( $this->getFromParamName(), ($this->date_from?->toString())?:'' );
		$this->listing->setParam( $this->getTillParamName(), ($this->date_till?->toString())?:'' );
		
	}
	
	public function catchForm( Form $form ): void
	{
		$this->date_from = $this->getDateTime($form->field( $this->getFromParamName() )->getValueRaw());
		$this->date_till = $this->getDateTime($form->field( $this->getTillParamName() )->getValueRaw());
		
		
		$this->listing->setParam( $this->getFromParamName(), ($this->date_from?->toString())?:'' );
		$this->listing->setParam( $this->getTillParamName(), ($this->date_till?->toString())?:'' );
	}
	
	public function generateFormFields( Form $form ): void
	{
		$date_form = new Form_Field_Date( $this->getFromParamName(), $this->getFromFormFieldLabel() );
		$date_form->setDefaultValue( $this->date_from );
		$date_form->setErrorMessages([
			Form_Field::ERROR_CODE_INVALID_FORMAT => ' '
		]);
		
		$this->addFormField( $date_form );
		
		$date_till = new Form_Field_Date( $this->getTillParamName(), $this->getTillFieldLabel() );
		$date_till->setDefaultValue( $this->date_till );
		$date_till->setErrorMessages([
			Form_Field::ERROR_CODE_INVALID_FORMAT => ' '
		]);
		
		$this->addFormField( $date_till );
		
	}
	
	
}