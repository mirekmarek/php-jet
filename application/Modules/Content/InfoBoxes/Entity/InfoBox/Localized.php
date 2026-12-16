<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\InfoBoxes\Entity;

use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\DataModel_Related_1toN;
use Jet\DataModel_IDController_Passive;

use Jet\Form_Definition;

use Jet\Form_Field;
use Jet\Locale;
use JetApplication\Admin_Form_Field_WYSIWYG;
use JetApplication\Application_Service_General;
use JetApplication\Entity_Definition;
use JetApplication\Entity_IsLocalized_Item_Interface;
use JetApplication\Entity_IsLocalized_Item_Trait;


#[DataModel_Definition(
	name: 'info_boxes_localized',
	database_table_name: 'info_boxes_localized',
	id_controller_class: DataModel_IDController_Passive::class,
	parent_model_class: InfoBox::class
)]
#[Entity_Definition(
	URI_fragment_suffix: '.html'
)]
class InfoBox_Localized extends DataModel_Related_1toN implements
	Entity_IsLocalized_Item_Interface
{
	use Entity_IsLocalized_Item_Trait;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255,
		is_key: true
	)]
	protected string $internal_code = '';
	
	
	#[DataModel_Definition(
		type: DataModel::TYPE_BOOL,
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_CHECKBOX,
		label: 'Is active',
	)]
	protected bool $is_active = true;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 655360,
	)]
	#[Form_Definition(
		type: Admin_Form_Field_WYSIWYG::TYPE,
		label: 'Text',
	)]
	protected string $content = '';
	
	public function getInternalCode(): string
	{
		return $this->internal_code;
	}
	
	public function setInternalCode( string $internal_code ): void
	{
		$this->internal_code = $internal_code;
	}

	
	
	public function getIsActive(): bool
	{
		return $this->is_active;
	}
	
	public function setIsActive( bool $is_active ): void
	{
		$this->is_active = $is_active;
	}
	
	
	public function getContent( bool $process_content=false ): string
	{
		if($process_content) {
			$content = $this->content;
			Application_Service_General::LinksManager()?->processLinks( $content );
			return $content;
		}
		
		return $this->content;
	}
	
	public function setContent( string $content ): void
	{
		$this->content = $content;
	}
	
	public static function getActiveByCode( string $internal_code, ?Locale $locale=null ) : ?static
	{
		$locale = $locale?:Locale::getCurrentLocale();
		
		return static::load([
			'internal_code' => $internal_code,
			'AND',
			'locale' => $locale,
			'AND',
			'is_active' => true
		]);
	}
	
}