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
abstract class DataListing_Filter extends DataListing_ElementBase_WithView
{
	protected string $view_relative_dir = 'list/filter/';
	
	/**
	 * @var array<string,Form_Field>
	 */
	protected array $form_fields = [];
	
	protected function getListingView() : ?MVC_View
	{
		return $this->listing->getFilterView();
	}
	
	protected function getView() : MVC_View
	{
		parent::getView();
		$this->view->setVar('filter', $this );
		return $this->view;
	}
	
	public function renderForm(): string
	{
		return $this->getView()->render( $this->getKey() );
	}
	
	public function tryDirectOpen() : bool
	{
		return false;
	}
	
	abstract public function catchParams(): void;
	
	abstract public function generateFormFields( Form $form ): void;
	
	abstract public function catchForm( Form $form ): void;
	
	abstract public function generateWhere() : void;
	
	abstract public function isActive(): bool;
	
	protected function addFormField( Form_Field $form_field ) : void
	{
		$this->form_fields[$form_field->getName()] = $form_field;
	}
	
	/**
	 * @return array<string,Form_Field>
	 */
	public function getFormFields(): array
	{
		return $this->form_fields;
	}
	
	
}
