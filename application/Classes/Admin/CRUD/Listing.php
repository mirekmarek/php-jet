<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing;
use Jet\DataModel;
use Jet\DataModel_Fetch_Instances;
use Jet\DataModel_Related_1toN;

abstract class Admin_CRUD_Listing extends DataListing {
	protected static string|DataModel|Entity_Interface $entity_class;
	
	public static function getEntityClass(): string|DataModel|Entity_Interface
	{
		return static::$entity_class;
	}
	
	public static function getEntityLocalizedItemClassName(): null|string|Entity_IsLocalized_Item_Interface|DataModel_Related_1toN
	{
		$entity = static::getEntityClass();
		
		if($entity instanceof Entity_IsLocalized_Interface) {
			return $entity::getLocalizedEntityClassName();
		}
		return null;
	}
	
	protected function getItemList(): DataModel_Fetch_Instances
	{
		/** @phpstan-ignore staticMethod.notFound */
		return static::getEntityClass()::fetchInstances();
	}
	
	protected function getIdList(): array
	{
		/** @phpstan-ignore staticMethod.notFound */
		$ids = static::getEntityClass()::fetchIDs( $this->getFilterWhere() );
		$ids->getQuery()->setOrderBy( $this->getQueryOrderBy() );
		
		return $ids->toArray();
	}
	
	public function itemGetter( int|string $id ): mixed
	{
		/** @phpstan-ignore staticMethod.notFound */
		return static::getEntityClass()::get( (string)$id );
	}
}