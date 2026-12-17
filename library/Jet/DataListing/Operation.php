<?php
/**
 *
 * @copyright Copyright (c) 2011-2022 Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


abstract class DataListing_Operation extends DataListing_ElementBase_WithView
{
	public const AFFECT_ALL_FILTERED = 'all_filtered';
	public const AFFECT_SELECTED = 'selected';
	
	protected string $view_relative_dir = 'list/operation/';
	
	protected string $title;
	
	protected ?Form $form = null;
	
	protected int $item_count_limit = 100;
	
	
	public function getTitle(): string
	{
		return Tr::_( $this->title );
	}
	
	protected function getListingView() : ?MVC_View
	{
		return $this->listing->getOperationView();
	}
	
	protected function getView() : MVC_View
	{
		parent::getView();
		$this->view->setVar('operation', $this );
		
		return $this->view;
	}
	
	
	
	public function getIcon() : string
	{
		return '';
	}
	
	public function getForm() : Form
	{
		if(!$this->form) {
			$form = new Form( 'list_operation_form_'.$this->getKey(), [] );
			
			$affect = new Form_Field_RadioButton('affect',  Tr::_( 'What to affect:', dictionary: Tr::COMMON_DICTIONARY));
			
			/**
			 * @var DataListing $listing
			 */
			$listing = $this->listing;
			
			if(
				$listing->filterIsActive()
				//&& $listing->getGrid()->getPaginator()->getDataItemsCount()<=$this->item_count_limit
			) {
				$options[static::AFFECT_ALL_FILTERED] = Tr::_( 'All filtered items', dictionary: Tr::COMMON_DICTIONARY );
			}
			
			$options[static::AFFECT_SELECTED] = Tr::_( 'Manually selected items', dictionary: Tr::COMMON_DICTIONARY );
			
			
			$affect->setSelectOptions( $options );
			$affect->setDefaultValue( static::AFFECT_SELECTED );
			$affect->setDoNotTranslateLabel( true );
			
			$form->addField( $affect );
			
			$selected_ids = new Form_Field_Textarea('selected_ids');
			$selected_ids->input()->addCustomCssClass('selected_ids');
			$selected_ids->label()->addCustomCssStyle('display: none');
			$selected_ids->container()->addCustomCssStyle('display: none');
			
			$form->addField( $selected_ids );

			$this->form = $form;
		}
		
		
		return $this->form;
	}
	
	
	public function renderForm(): string
	{
		return $this->getView()->render( $this->getKey() );
	}
	
	public function canBeHandled() : bool
	{
		return true;
	}
	
	
	/**
	 * @return array<string|int>
	 */
	protected function getPefrormIds() : array
	{
		
		$form = $this->form;
		$all_ids = $this->listing->getAllIds();
		
		switch($form->field('affect')->getValue()) {
			case static::AFFECT_ALL_FILTERED:
				return $all_ids;
			
			case static::AFFECT_SELECTED:
				$_ids = $this->form->field('selected_ids')->getValue();
				$_ids = explode( ',', $_ids );
				
				$ids = [];
				foreach( $_ids as $id ) {
					if(in_array( $id, $all_ids )) {
						$ids[] = $id;
					}
				}
				
				return $ids;
		}
		
		return [];
	}
	
	
	public function preparePerform() : bool
	{
		return $this->getForm()->catch();
	}
	
	abstract public function perform(): void;
	
}