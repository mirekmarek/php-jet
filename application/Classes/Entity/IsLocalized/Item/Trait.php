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
use Jet\DataModel_Fetch_Instances;
use Jet\Locale;
use Jet\MVC;

trait Entity_IsLocalized_Item_Trait
{
	protected Entity_IsLocalized_Interface $_master_entity;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_ID,
		is_id: true,
		related_to: 'main.id',
		do_not_export: true
	)]
	protected string|null $master_entity_id = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_LOCALE,
		is_id: true,
		do_not_export: true
	)]
	protected Locale|null $locale = null;
	
	public function getMasterEntity(): Entity_IsLocalized_Interface
	{
		return $this->_master_entity;
	}
	
	public function setMasterEntity( Entity_IsLocalized_Interface $article ): void
	{
		$this->_master_entity = $article;
	}
	
	
	public function getArrayKeyValue(): string
	{
		return $this->locale->toString();
	}
	
	public function getMasterEntityId(): string
	{
		return $this->master_entity_id;
	}
	
	public function setMasterEntityId( string $master_entity_id ): void
	{
		$this->master_entity_id = $master_entity_id;
	}
	
	public function getLocale(): Locale
	{
		return $this->locale;
	}
	
	public function setLocale( Locale|string $locale ): void
	{
		if( !($locale instanceof Locale) ) {
			$locale = new Locale( $locale );
		}
		$this->locale = $locale;
	}
	
	
	/**
	 * @return array<static>|DataModel_Fetch_Instances
	 */
	public static function getListForCurrentLocale(): array|DataModel_Fetch_Instances
	{
		$list = static::fetchInstances(
			[
				'locale' => MVC::getLocale(),
				'AND',
				'is_active' => true
			]
		);
		$list->getQuery()->setOrderBy( '-date_time' );
		
		return $list;
	}
	
	/**
	 * @param Locale $locale
	 * @return array<static>|DataModel_Fetch_Instances
	 */
	public static function getListForLocale( Locale $locale ): array|DataModel_Fetch_Instances
	{
		$list = static::fetchInstances(
			[
				'locale' => $locale,
			]
		);
		
		$list->getQuery()->setOrderBy( '-date_time' );
		
		return $list;
	}
	

}