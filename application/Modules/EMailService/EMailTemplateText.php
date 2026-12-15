<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\EMailService;

use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\DataModel_Fetch_Instances;
use Jet\DataModel_IDController_AutoIncrement;
use Jet\EMail_Template;
use Jet\EMail_Template_Text_Attachment_Interface;
use Jet\EMail_Template_Text_Interface;
use Jet\Form;
use Jet\Locale;
use Jet\Form_Field;
use Jet\Form_Definition;
use Jet\Mailing_Email;
use JetApplication\Application_Service_General;
use JetApplication\Entity_Interface;
use JetApplication\Admin_Form_Field_WYSIWYG;

#[DataModel_Definition(
	name: 'email_template_text',
	database_table_name: 'email_templates',
	id_controller_class: DataModel_IDController_AutoIncrement::class,
	id_controller_options: [
		'id_property_name' => 'id'
	]
)]
class EMailTemplateText extends DataModel implements EMail_Template_Text_Interface, Entity_Interface
{
	protected ?Form $_form_edit = null;
	
	protected ?Form $_form_add = null;

	#[DataModel_Definition(
		type: DataModel::TYPE_ID_AUTOINCREMENT,
		is_id: true
	)]
	protected int $id = 0;
	
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		is_key: true,
		max_len: 255
	)]
	protected string $template_class_name = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_LOCALE
	)]
	protected ?Locale $locale = null;
	
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		is_key: true,
		max_len: 255
	)]
	protected string $specification = '';
	
	
	#[DataModel_Definition(
		type: DataModel::TYPE_BOOL,
		is_key: true
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_CHECKBOX,
		label: 'Is active',
		is_required: false,
		error_messages: [
		]
	)]
	protected bool $is_active = false;
	
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Internal name:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $internal_name = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 65535
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_TEXTAREA,
		label: 'Internal description:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $internal_description = '';
	

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_EMAIL,
		label: 'Sender - e-mail:',
		is_required: false,
	)]
	protected string $sender_email = '';

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Sender - name:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $sender_name = '';

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Subject:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $subject = '';

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 999999
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_TEXTAREA,
		label: 'Template - text version:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $body_txt = '';

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 999999
	)]
	#[Form_Definition(
		type: Admin_Form_Field_WYSIWYG::TYPE,
		label: 'Template - HTML version:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $body_html = '';

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_SELECT,
		label: 'Layout:',
		is_required: false,
		select_options_creator: [
			self::class,
			'getTemplatesScope'
		],
		error_messages: [
		]
	)]
	protected string $layout_id = '';
	
	/**
	 * @var array<string,EMailTemplateText_Attachment>
	 */
	#[DataModel_Definition(
		type: DataModel::TYPE_DATA_MODEL,
		data_model_class: EMailTemplateText_Attachment::class
	)]
	protected array $attachments = [];
	

	public function getEditForm() : Form
	{
		if(!$this->_form_edit) {
			$this->_form_edit = $this->createForm('edit_form');
		}
		
		return $this->_form_edit;
	}

	public function catchEditForm() : bool
	{
		return $this->getEditForm()->catch();
	}

	public function getAddForm() : Form
	{
		if(!$this->_form_add) {
			$this->_form_add = $this->createForm('add_form');
		}
		
		return $this->_form_add;
	}

	public function catchAddForm() : bool
	{
		return $this->getAddForm()->catch();
	}

	public static function get( int|string $id ) : static|null
	{
		return static::load( $id );
	}

	/**
	 * @noinspection PhpDocSignatureInspection
	 * @return static[]|DataModel_Fetch_Instances
	 */
	public static function getList() : iterable
	{
		$where = [];
		
		return static::fetchInstances( $where );
	}

	public function getId() : int
	{
		return $this->id;
	}

	public function setTemplateClassName( string $value ) : void
	{
		$this->template_class_name = $value;
	}

	public function getTemplateClassName() : string
	{
		return $this->template_class_name;
	}
	
	public function getSpecification(): string
	{
		return $this->specification;
	}
	
	public function setSpecification( string $specification ): void
	{
		$this->specification = $specification;
	}

	

	public function setSenderEmail( string $sender_email ) : void
	{
		$this->sender_email = $sender_email;
	}

	public function getSenderEmail() : string
	{
		return $this->sender_email;
	}

	public function setSenderName( string $sender_name ) : void
	{
		$this->sender_name = $sender_name;
	}

	public function getSenderName() : string
	{
		return $this->sender_name;
	}

	public function setSubject( string $subject ) : void
	{
		$this->subject = $subject;
	}

	public function getSubject() : string
	{
		return $this->subject;
	}

	public function setBodyTxt( string $text ) : void
	{
		$this->body_txt = $text;
	}

	public function getBodyTxt() : string
	{
		return $this->body_txt;
	}

	public function setBodyHtml( string $html ) : void
	{
		$this->body_html = $html;
	}

	public function getBodyHtml() : string
	{
		return $this->body_html;
	}

	public function setLayoutId( string $layout_id ) : void
	{
		$this->layout_id = $layout_id;
	}

	public function getLayoutId() : string
	{
		return $this->layout_id;
	}

	public function setInternalName( string $value ) : void
	{
		$this->internal_name = $value;
	}

	public function getInternalName() : string
	{
		return $this->internal_name;
	}

	public function setInternalDescription( string $value ) : void
	{
		$this->internal_description = $value;
	}

	public function getInternalDescription() : string
	{
		return $this->internal_description;
	}

	public function setIsActive( bool $state ) : void
	{
		$this->is_active = $state;
	}

	public function getIsActive() : bool
	{
		return $this->is_active;
	}

	public function setLocale( Locale $locale ) : void
	{
		$this->locale = $locale;
	}

	public function getLocale() : Locale
	{
		return $this->locale;
	}
	
	public function deleteAttachement( string $file_id ) : void
	{
		if(isset($this->attachments[$file_id])) {
			$this->attachments[$file_id]->delete();
			unset( $this->attachments[$file_id] );
		}
	}
	
	public function addAttachement( string $file_id ) : void
	{
		
		if(
			( $file_id ) &&
			( $file = Application_Service_General::FileManager()->getFile( $file_id ) )
		) {
			$attachement = new EMailTemplateText_Attachment();
			$attachement->setTemplateId( $this->getId() );
			$attachement->setFileId( $file->getId() );
			
			$this->attachments[$file->getId()] = $attachement;
			$attachement->save();
		}
		
	}
	
	/**
	 * @return array<EMail_Template_Text_Attachment_Interface>
	 */
	public function getAttachments(): array
	{
		return $this->attachments;
	}
	
	/**
	 * @return array<string,string>
	 */
	public static function getTemplatesScope() : array
	{
		return EMailLayout::getScope();
	}
	
	public function getTitle(): string
	{
		return $this->getInternalName();
	}
	
	public function getTemplateInstance() : ?EMail_Template
	{
		$template_class = $this->getTemplateClassName();
		
		if(!class_exists( $template_class, true )) {
			$template = null;
		} else {
			/**
			 * @var EMail_Template $template
			 */
			$template = new $template_class();
		}
		
		return $template;
	}
	
	public function createTestEmail() : Mailing_Email
	{
		$template = $this->getTemplateInstance();
		if(!$template) {
			var_dump($this->getTemplateClassName());
			die();
		}
		
		return $template->createTestEmail( $this->getLocale(), $this->getSpecification() );
		
	}
}
