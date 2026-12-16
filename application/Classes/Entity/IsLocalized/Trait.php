<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\DataModel_Definition_Property_DataModel;
use Jet\DataModel_Related_1toN;
use Jet\Form_Definition;
use Jet\Locale;
use Jet\MVC;

trait Entity_IsLocalized_Trait
{
	/**
	 * @var array<string,object&Entity_IsLocalized_Item_Interface>
	 */
	#[DataModel_Definition(
		type: DataModel::TYPE_DATA_MODEL,
		data_model_class: Entity_IsLocalized_Item_Interface::class
	)]
	#[Form_Definition(is_sub_forms:true)]
	protected array $localized = [];
	
	public function afterLoad() : void
	{
		$this->initLocalized();
	}
	
	
	/**
	 * @return array<string,Locale>
	 */
	public static function getLocales() : array
	{
		/** @phpstan-ignore return.type */
		return Application_Web::getBase()->getLocales();
	}

	
	public static function getLocalizedEntityClassName() : string|Entity_IsLocalized_Item_Interface|DataModel_Related_1toN
	{
		/** @var DataModel_Definition_Property_DataModel $definition */
		$definition = static::getDataModelDefinition()->getProperty('localized');
		/** @phpstan-ignore return.type */
		return $definition->getValueDataModelClass();
	}
	
	public static function getLocalizedEntityModelNale() : string
	{
		/** @var DataModel_Definition_Property_DataModel $definition */
		$definition = static::getDataModelDefinition()->getProperty('localized');
		/** @phpstan-ignore return.type */
		return $definition->getName();
	}
	
	
	public function initLocalized() : void
	{
		$class_name = static::getLocalizedEntityClassName();
		
		$localized = [];
		foreach( static::getLocales() as $lc_str => $locale ) {
			
			if( !isset( $this->localized[$lc_str] ) ) {
				
				/** @var Entity_IsLocalized_Item_Interface $item */
				$item = new $class_name( $this->getId(), $locale );
				$item->setLocale( $locale );
				$this->initLocalized_setupNewItem( $item );
				
				$localized[$lc_str] = $item;
			} else {
				$localized[$lc_str] = $this->localized[$lc_str];
			}
			
			$localized[$lc_str]->setMasterEntity( $this );
		}
		
		/** @phpstan-ignore assign.propertyType */
		$this->localized = $localized;
	}
	
	protected function initLocalized_setupNewItem( Entity_IsLocalized_Item_Interface $localized_item ) : void
	{
	}
	
	
	public function getLocalized( ?Locale $locale = null ): Entity_IsLocalized_Item_Interface
	{
		if( !$locale ) {
			$locale = MVC::getLocale();
		}
		return $this->localized[$locale->toString()];
	}
	
	
}