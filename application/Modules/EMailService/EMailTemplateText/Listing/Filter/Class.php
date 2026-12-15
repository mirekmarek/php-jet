<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\EMailService;

use Jet\Form_Field_Select;
use Jet\Tr;
use JetApplication\Admin_CRUD_Listing_Filter_OptionSelect;

class EMailTemplateText_Listing_Filter_Class extends Admin_CRUD_Listing_Filter_OptionSelect
{
	
	public const KEY = 'class';
	
	public function generateWhere(): void
	{
		if( $this->selected_value ) {
			$this->listing->addFilterWhere( [
				'template_class_name' => $this->selected_value
			] );
		}
	}
	
	public function getParamName(): string
	{
		return 'class';
	}
	
	public function getFormFieldLabel(): string
	{
		return 'Class';
	}
	
	protected function setFieldSelectOptions( Form_Field_Select $field ): void
	{
		$classes = EMailTemplateText::dataFetchCol(
			select: ['template_class_name'],
			order_by: ['template_class_name']
		);
		
		$options = ['' => Tr::_('- all -')];
		foreach($classes as $class) {
			$options[$class] = $class;
		}
		
		$field->setSelectOptions( $options );
		
	}
}