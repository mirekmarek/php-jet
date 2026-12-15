<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Filter_OptionSelect;
use Jet\Form_Field_Select;
use Jet\Tr;

class Admin_CRUD_Listing_Filter_IsActive extends DataListing_Filter_OptionSelect
{
	public const KEY = 'is_active';
	
	public function renderForm() : string
	{
		return Application_Service_Admin::DataListingUI()->renderListingFilter( filter: $this );
	}
	
	public function generateWhere(): void
	{
		if($this->selected_value) {
			$this->listing->addFilterWhere(['is_active'=>$this->selected_value=='active']);
		}
	}
	
	public function getParamName(): string
	{
		return 'is_active';
	}
	
	public function getFormFieldLabel(): string
	{
		return Tr::_('Is active', dictionary: Application_Service_Admin::DataListingUI()->getModuleManifest()->getName());
	}
	
	protected function setFieldSelectOptions( Form_Field_Select $field ): void
	{
		$dictionary = Application_Service_Admin::DataListingUI()->getModuleManifest()->getName();
		
		$field->setSelectOptions([
			'' => Tr::_('- all -', dictionary: $dictionary),
			'active' => Tr::_('Is active', dictionary: $dictionary),
			'non-active' => Tr::_('Is not active', dictionary: $dictionary)
		]);

	}
}