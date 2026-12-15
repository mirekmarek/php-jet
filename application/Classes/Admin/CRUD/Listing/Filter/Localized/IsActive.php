<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Filter;
use Jet\DataModel_Related_1toN;
use Jet\Form;
use Jet\Form_Field_Select;
use Jet\Http_Request;
use Jet\Locale;
use Jet\Tr;
use Jet\UI;

abstract class Admin_CRUD_Listing_Filter_Localized_IsActive extends DataListing_Filter
{
	public const KEY = 'is_active';
	protected string $title = 'Is active';
	
	/**
	 * @var array<string,Form_Field_Select>
	 */
	protected array $form_fields = [];
	
	/**
	 * @var array<string,string>
	 */
	protected array $selected_values = [];
	

	
	/**
	 * @return array<string,Locale>
	 */
	protected function getLocales() : array
	{
		$listing = $this->listing;
		/** @var Admin_CRUD_Listing $listing */
		
		/**
		 * @var Entity_IsLocalized_Interface $entity
		 */
		$entity = $listing::getEntityClass();
		return $entity::getLocales();
	}
	
	public function renderForm() : string
	{
		$dictionary = Application_Service_Admin::DataListingUI()->getModuleManifest()->getName();
		
		return Application_Service_Admin::DataListingUI()->renderListingFilter(
			filter: $this,
			title: Tr::_($this->title, dictionary: $dictionary),
			renderer: function() {
			echo '<fieldset><legend class="sr-only">'.Tr::_('Is active').'</legend>';
				echo '<div style="display: flex;gap:30px;">';
					foreach($this->getLocales() as $locale_str=>$locale) {
						echo '<div style="display: grid;grid-template-columns: 30px 1fr;align-items: center;gap: 5px">';
						$form_field = $this->form_fields[$locale_str];
						
						echo UI::flag( $locale );
						echo $form_field->input();
						echo '</div>';
					}
				echo '</div>';
			echo '</fieldset>';
		} );
	}
	
	public function generateWhere(): void
	{
		if(!$this->isActive()) {
			return;
		}
		
		$listing = $this->listing;
		/** @var Admin_CRUD_Listing $listing */
		
		/**
		 * @var Entity_IsLocalized_Interface $entity
		 */
		$entity = $listing::getEntityClass();
		/**
		 * @var DataModel_Related_1toN $localized_class_name
		 */
		$localized_class_name = $entity::getLocalizedEntityClassName();
		
		
		$ids = [];
		foreach($this->selected_values as $locale_str=>$value) {
			if($value) {
				$localized_ids = $localized_class_name::dataFetchCol(
					select: ['master_entity_id'],
					where: [
						'locale' => new Locale($locale_str),
						'AND',
						'is_active' => ($value=='active')
					]
				);
				
				if(!$localized_ids) {
					$localized_ids = ['0'];
				}
				
				$ids[] = $localized_ids;
			}
		}
		
		if(count($ids)==1) {
			$ids = $ids[0];
		} else {
			$ids = call_user_func_array('array_intersect', $ids);
		}
		
		if(!$ids) {
			$ids = ['0'];
		}
		
		$this->listing->addFilterWhere(['id'=>$ids]);

	}
	
	
	
	public function catchParams(): void
	{
		foreach($this->getLocales() as $locale_str=>$locale) {
			$param_name = 'is_active_'.$locale_str;
			
			$this->selected_values[$locale_str] = Http_Request::GET()->getString( $param_name );
			$this->listing->setParam( $param_name, $this->selected_values[$locale_str] );
		}
	}
	
	public function generateFormFields( Form $form ): void
	{
		$dictionary = Application_Service_Admin::DataListingUI()->getModuleManifest()->getName();
		
		foreach($this->getLocales() as $locale_str=>$locale) {
			$form_field = new Form_Field_Select('is_active_'.$locale_str, '');
			$form_field->setSelectOptions([
				'' => Tr::_('- all -', dictionary: $dictionary),
				'active' => Tr::_('Is active', dictionary: $dictionary),
				'non-active' => Tr::_('Is not active', dictionary: $dictionary)
			]);
			$form_field->setDefaultValue( $this->selected_values[$locale_str]??'' );
			
			$this->form_fields[$locale_str] = $form_field;
			
			$form->addField( $form_field );
		}
	}
	
	public function catchForm( Form $form ): void
	{
		foreach($this->getLocales() as $locale_str=>$locale) {
			$param_name = 'is_active_'.$locale_str;
			
			$this->selected_values[$locale_str] = $form->field( $param_name )->getValue();
			$this->listing->setParam($param_name , $this->selected_values[$locale_str] );
		}
	}
	
	public function isActive(): bool
	{
		foreach($this->selected_values as $locale_str=>$value) {
			if($value) {
				return true;
			}
		}
		
		return false;
	}
}