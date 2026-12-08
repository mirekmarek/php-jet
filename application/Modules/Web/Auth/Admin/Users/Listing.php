<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Web\Auth\Admin\Users;

use Jet\DataModel_Fetch_Instances;
use JetApplicationModule\Web\Auth\Entity\Visitor;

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
		$this->addColumn( new Listing_Column_FirstName() );
		$this->addColumn( new Listing_Column_Surname() );
		$this->addColumn( new Listing_Column_IsBlocked() );
		
		
		$this->addFilter( new Listing_Filter_Search() );
		$this->addFilter( new Listing_Filter_Role() );
		$this->addFilter( new Listing_Filter_IsBlocked() );
		
		$this->addOperation( new Listing_Operation_Block() );
		$this->addOperation( new Listing_Operation_Unblock() );
	}
	
	
	protected function getItemList(): DataModel_Fetch_Instances
	{
		return Visitor::fetchInstances();
	}
	
	protected function getIdList(): array
	{
		$ids = Visitor::fetchIDs( $this->getFilterWhere() );
		$ids->getQuery()->setOrderBy( $this->getQueryOrderBy() );
		
		return $ids->toArray();
	}

	
	public function itemGetter( int|string $id ): mixed
	{
		return Visitor::get( $id );
	}
}