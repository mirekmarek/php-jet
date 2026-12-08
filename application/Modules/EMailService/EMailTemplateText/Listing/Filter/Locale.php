<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\EMailService;

use Jet\Form_Field_Select;
use Jet\Locale;
use Jet\Tr;
use JetApplication\Admin_CRUD_Listing_Filter_OptionSelect;

class EMailTemplateText_Listing_Filter_Locale extends Admin_CRUD_Listing_Filter_OptionSelect
{
	
	public const KEY = 'locale';
	
	public function generateWhere(): void
	{
		if( $this->selected_value ) {
			$this->listing->addFilterWhere( [
				'locale' => $this->selected_value
			] );
		}
	}
	
	public function getParamName(): string
	{
		return 'locale';
	}
	
	public function getFormFieldLabel(): string
	{
		return Tr::_('Locale');
	}
	
	protected function setFieldSelectOptions( Form_Field_Select $field ): void
	{
		$locale_codes = EMailTemplateText::dataFetchCol(
			select: ['locale'],
			order_by: ['locale']
		);
		
		$options = ['' => Tr::_('- all -')];
		foreach($locale_codes as $locale) {
			/**
			 * @var Locale $locale
			 */
			$code = (string)$locale;
			if(isset($options[$code])) {
				continue;
			}
			
			$options[$code] = $locale->getName();
		}
		
		$field->setSelectOptions( $options );
		
	}
}