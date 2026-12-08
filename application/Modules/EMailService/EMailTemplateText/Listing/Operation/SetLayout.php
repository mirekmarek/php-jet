<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\EMailService;

use Jet\Form;
use Jet\Form_Field_Select;
use JetApplication\Admin_CRUD_Listing_Operation_Common;

class EMailTemplateText_Listing_Operation_SetLayout extends Admin_CRUD_Listing_Operation_Common {
	
	public const KEY = 'set-layout';
	protected string $title = 'Set layout';
	protected string $button_label = 'Set';
	protected string $button_icon = 'save';
	
	public function getForm() : Form
	{
		if($this->form===null) {
			$form = parent::getForm();
			
			$layout = new Form_Field_Select('layout');
			$layout->setLabel('Layour:');
			$layout->setSelectOptions( EMailLayout::getScope() );
			
			$form->addField( $layout );
		}
		
		return $this->form;
	}
	
	public function perform(): void
	{
		$form  = $this->getForm();
		if($form->catch()) {
			$layout = $form->getField('layout')->getValue();
			
			foreach($this->getPefrormIds() as $id) {
				$template = EMailTemplateText::load( $id );
				if(!$template) {
					continue;
				}
				
				$template->setLayoutId( $layout );
				$template->save();
			}
		}
	}
}