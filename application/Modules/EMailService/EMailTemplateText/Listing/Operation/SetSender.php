<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\EMailService;

use Jet\Form;
use Jet\Form_Field_Email;
use Jet\Form_Field_Input;
use JetApplication\Admin_CRUD_Listing_Operation_Common;

class EMailTemplateText_Listing_Operation_SetSender extends Admin_CRUD_Listing_Operation_Common {
	
	public const KEY = 'set-sender';
	protected string $title = 'Set sender';
	protected string $button_label = 'Set';
	protected string $button_icon = 'save';
	
	public function getForm() : Form
	{
		if($this->form===null) {
			$form = parent::getForm();
			
			$sender_email = new Form_Field_Email('sender_email');
			$sender_email->setLabel('Sender - email:');
			$form->addField( $sender_email );
			
			$sender_name = new Form_Field_Input('sender_name');
			$sender_name->setLabel('Sender - name:');
			$form->addField( $sender_name );
		}
		
		return $this->form;
	}
	
	public function perform(): void
	{
		$form  = $this->getForm();
		if($form->catch()) {
			$sender_email = $form->getField('sender_email')->getValue();
			$sender_name = $form->getField('sender_name')->getValue();
			
			foreach($this->getPefrormIds() as $id) {
				$template = EMailTemplateText::load( $id );
				if(!$template) {
					continue;
				}
				
				$template->setSenderName( $sender_name );
				$template->setSenderEmail( $sender_email );
				$template->save();
			}
		}
	}
}