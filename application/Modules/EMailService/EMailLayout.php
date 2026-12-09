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
use Jet\EMail_Template_Layout_Interface;
use Jet\Form;
use Jet\Form_Field;
use Jet\Form_Definition;
use JetApplication\Admin_CRUD_Entity_Interface;
use JetApplication\Admin_Form_Field_WYSIWYG;

#[DataModel_Definition(
	name: 'layout',
	database_table_name: 'email_layouts',
	id_controller_class: DataModel_IDController_AutoIncrement::class,
	id_controller_options: [
		'id_property_name' => 'id'
	]
)]
class EMailLayout extends DataModel implements EMail_Template_Layout_Interface, Admin_CRUD_Entity_Interface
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
		max_len: 9999999
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_TEXTAREA,
		label: 'Layout - text version:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $layout_txt = '%body%';

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 9999999
	)]
	#[Form_Definition(
		type: Admin_Form_Field_WYSIWYG::TYPE,
		label: 'Layout - HTML version:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $layout_html = '%body%';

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
	
	public function getInternalName(): string
	{
		return $this->internal_name;
	}
	
	public function setInternalName( string $internal_name ): void
	{
		$this->internal_name = $internal_name;
	}
	
	public function getInternalDescription(): string
	{
		return $this->internal_description;
	}
	
	public function setInternalDescription( string $internal_description ): void
	{
		$this->internal_description = $internal_description;
	}
	
	public function setLayoutTxt( string $text ) : void
	{
		$this->layout_txt = $text;
	}

	public function getLayoutTxt() : string
	{
		return $this->layout_txt;
	}

	public function setLayoutHtml( string $html ) : void
	{
		$this->layout_html = $html;
	}

	public function getLayoutHtml() : string
	{
		return $this->layout_html;
	}
	
	/**
	 * @return array<string,string>
	 */
	public static function getScope() : array
	{
		$templates = [
			'' => ''
		];
		
		$_templates = static::dataFetchPairs(
			select: ['id', 'internal_name'],
			order_by: ['internal_name']
		);
		
		foreach($_templates as $id=>$name) {
			$templates[$id] = $name;
		}
		
		return $templates;
	}
	
	public function getTitle(): string
	{
		return $this->getInternalName();
	}
}
