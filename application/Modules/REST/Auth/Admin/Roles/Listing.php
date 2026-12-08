<?php

/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\REST\Auth\Admin\Roles;

use Jet\DataModel_Fetch_Instances;
use JetApplicationModule\REST\Auth\Entity\Role;

use Jet\DataListing;


/**
 *
 */
class Listing extends DataListing
{
	public function __construct()
	{
		$this->addColumn( new Listing_Column_ID() );
		$this->addColumn( new Listing_Column_Name() );
		$this->addColumn( new Listing_Column_Description() );
		
		$this->setDefaultSort('+name');
		
		$this->addFilter( new Listing_Filter_Search() );
		
	}
	
	
	/**
	 * @return Role[]|DataModel_Fetch_Instances
	 * @noinspection PhpDocSignatureInspection
	 */
	protected function getItemList(): DataModel_Fetch_Instances
	{
		/** @phpstan-ignore return.type */
		return Role::getList();
	}
	
	protected function getIdList(): array
	{
		$ids = Role::fetchIDs( $this->getFilterWhere() );
		$ids->getQuery()->setOrderBy( $this->getQueryOrderBy() );
		
		return $ids->toArray();
	}
	
	public function itemGetter( int|string $id ): mixed
	{
		return Role::get( (string)$id );
	}
	
}