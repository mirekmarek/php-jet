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
use Jet\DataModel_IDController_AutoIncrement;
use Jet\EMail_Template_Layout_Interface;
use Jet\Form_Field;
use Jet\Form_Definition;
use Jet\Locale;
use Jet\MVC;
use Jet\UI;
use JetApplication\Entity_HasInternalParams_Interface;
use JetApplication\Entity_HasInternalParams_Trait;
use JetApplication\Entity_Interface;
use JetApplication\Admin_Form_Field_WYSIWYG;
use JetApplication\Entity_Trait;

#[DataModel_Definition(
	name: 'layout',
	database_table_name: 'email_layouts',
	id_controller_class: DataModel_IDController_AutoIncrement::class,
	id_controller_options: [
		'id_property_name' => 'id'
	]
)]
class EMailLayout extends DataModel implements EMail_Template_Layout_Interface, Entity_Interface, Entity_HasInternalParams_Interface
{
	use Entity_Trait;
	use Entity_HasInternalParams_Trait;

	#[DataModel_Definition(
		type: DataModel::TYPE_ID_AUTOINCREMENT,
		is_id: true
	)]
	protected int $id = 0;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_LOCALE
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_SELECT,
		label: 'Locale:',
		is_required: true,
		select_options_creator: [
			self::class,
			'getLocalesScope'
		],

	)]
	protected ?Locale $locale = null;
	
	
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
	
	/**
	 * @return array<string,string>
	 */
	public static function getLocalesScope() : array
	{
		$scope = [];
		foreach(MVC::getBases() as $base) {
			foreach($base->getLocales(false) as $locale) {
				/** @var Locale $locale */
				$scope[$locale->toString()] = strip_tags(UI::flag($locale)).' '.$locale->getName();
			}
		}
		
		return $scope;
	}
	
	public function getLocale(): ?Locale
	{
		return $this->locale;
	}
	
	public function setLocale( null|Locale|string $locale ): void
	{
		if(is_string($locale)) {
			if(!$locale) {
				$locale = null;
			} else {
				$locale = new Locale($locale);
			}
		}
		$this->locale = $locale;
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
	public static function getScope( ?Locale $locale=null ) : array
	{
		$templates = [
			'' => ''
		];
		
		$where = [];
		
		if($locale) {
			$where = ['locale'=>$locale];
		}
		
		$_templates = static::dataFetchAll(
			select: ['id', 'internal_name', 'locale'],
			where: $where,
			order_by: ['internal_name']
		);
		
		foreach($_templates as $lj) {
			$templates[$lj['id']] = strip_tags(UI::flag($lj['locale'])).' '.$lj['internal_name'];
		}
		
		return $templates;
	}
	
	public function getTitle(): string
	{
		return $this->getInternalName();
	}
}
