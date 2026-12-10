<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Logger;

use Jet\DataListing;
use Jet\DataModel_Fetch_Instances;

/**
 *
 */
class Listing extends DataListing {
	
	public function __construct()
	{
		$this->addColumn( new Listing_Column_ID() );
		$this->addColumn( new Listing_Column_Base() );
		$this->addColumn( new Listing_Column_DateTime() );
		$this->addColumn( new Listing_Column_EventClass() );
		$this->addColumn( new Listing_Column_Event() );
		$this->addColumn( new Listing_Column_EventMessage() );
		$this->addColumn( new Listing_Column_ContextObjectId() );
		$this->addColumn( new Listing_Column_ContextObjectName() );
		$this->addColumn( new Listing_Column_UserId() );
		$this->addColumn( new Listing_Column_Username() );
		
		$this->setDefaultSort( '-id' );
		
		$this->addFilter( new Listing_Filter_Search() );
		$this->addFilter( new Listing_Filter_Base() );
		$this->addFilter( new Listing_Filter_EventClass() );
		$this->addFilter( new Listing_Filter_Event() );
		$this->addFilter( new Listing_Filter_DateTime() );
		$this->addFilter( new Listing_Filter_User() );
		$this->addFilter( new Listing_Filter_ContextObject() );
		
		$this->addExport( new Listing_Export_CSV() );
	}
	
	
	protected function getItemList(): DataModel_Fetch_Instances
	{
		return Event::fetchInstances();
	}
	
	protected function getIdList(): array
	{
		$ids = Event::fetchIDs( $this->getFilterWhere() );
		$ids->getQuery()->setOrderBy( $this->getQueryOrderBy() );
		
		return $ids->toArray();
	}
	
	public function itemGetter( int|string $id ): mixed
	{
		return Event::load( $id );
	}
	
}