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
use Jet\Form_Definition;
use Jet\Locale;
use Jet\DataModel_IDController_UniqueString;
use Jet\MVC_Cache;
use JetApplication\Entity_HasInternalCode_Interface;
use JetApplication\Entity_HasInternalCode_Trait;
use JetApplication\Entity_HasInternalParams_Interface;
use JetApplication\Entity_HasInternalParams_Trait;
use JetApplication\Entity_Interface;
use JetApplication\Entity_IsLocalized_Interface;
use JetApplication\Entity_IsLocalized_Item_Interface;
use JetApplication\Entity_IsLocalized_Trait;
use JetApplication\Entity_Trait;


/**
 * @method InfoBox_Localized getLocalized(?Locale $locale = null)
 */
#[DataModel_Definition(
	name: 'info_boxes',
	database_table_name: 'info_boxes',
	id_controller_class: DataModel_IDController_UniqueString::class,
	id_controller_options: [
		'id_property_name' => 'id'
	]
)]
class InfoBox extends DataModel implements
	Entity_Interface,
	Entity_IsLocalized_Interface,
	Entity_HasInternalParams_Interface,
	Entity_HasInternalCode_Interface
{
	use Entity_Trait;
	use Entity_IsLocalized_Trait;
	use Entity_HasInternalParams_Trait;
	use Entity_HasInternalCode_Trait;
	
	
	#[DataModel_Definition(
		type: DataModel::TYPE_ID,
		is_id: true
	)]
	protected string $id = '';
	
	
	/**
	 * @var array<string,InfoBox_Localized>
	 */
	#[DataModel_Definition(
		type: DataModel::TYPE_DATA_MODEL,
		data_model_class: InfoBox_Localized::class
	)]
	#[Form_Definition(is_sub_forms:true)]
	protected array $localized = [];
	
	public function setInternalCode( string $internal_code ): void
	{
		$this->internal_code = $internal_code;
		foreach($this->localized as $localized) {
			$localized->setInternalCode( $this->internal_code );
		}
	}
	
	protected function initLocalized_setupNewItem( Entity_IsLocalized_Item_Interface $localized_item ) : void
	{
		/** @var InfoBox_Localized $localized_item */
		$localized_item->setInternalCode( $this->getInternalCode() );
	}
	
	
	public function afterUpdate(): void
	{
		MVC_Cache::reset();
	}
	
	public function afterDelete(): void
	{
		MVC_Cache::reset();
	}

	public function afterAdd(): void
	{
		MVC_Cache::reset();
	}
	
	public function getTitle(): string
	{
		return $this->getInternalName();
	}
}