<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\REST\Auth\Admin\Users;

use Jet\DataModel_Fetch_Instances;
use JetApplicationModule\REST\Auth\Entity\APIUser;

use Jet\DataListing;

/**
 *
 */
class Listing extends DataListing
{
	
	public function __construct()
	{
		
		$this->addColumn( new Listing_Column_ID() );
		$this->addColumn( new Listing_Column_Username() );
		$this->addColumn( new Listing_Column_IsBlocked() );
		
		
		$this->addFilter( new Listing_Filter_Search() );
		$this->addFilter( new Listing_Filter_Role() );
		$this->addFilter( new Listing_Filter_IsBlocked() );
		
		$this->addOperation( new Listing_Operation_Block() );
		$this->addOperation( new Listing_Operation_Unblock() );
		
	}
	
	
	protected function getItemList(): DataModel_Fetch_Instances
	{
		return APIUser::fetchInstances();
	}
	
	protected function getIdList(): array
	{
		$ids = APIUser::fetchIDs( $this->getFilterWhere() );
		$ids->getQuery()->setOrderBy( $this->getQueryOrderBy() );
		
		return $ids->toArray();
	}
	
	public function itemGetter( int|string $id ): mixed
	{
		return APIUser::get( $id );
	}
}