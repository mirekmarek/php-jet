<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\EMailService;

use Jet\DataListing;
use Jet\DataModel_Fetch_Instances;

/**
 *
 */
class EMailLayout_Listing extends DataListing
{
	
	public function __construct()
	{
		$this->addColumn( new EMailLayout_Listing_Column_InternalName() );
		$this->addColumn( new EMailLayout_Listing_Column_Locale() );
		
		$this->addFilter( new EMailLayout_Listing_Filter_Search() );
		$this->addFilter( new EMailLayout_Listing_Filter_Locale() );
		
		$this->setColumnViewRelativeDir('layouts/list/column/');
		$this->setFilterViewRelativeDir('layouts/list/filter/');
		$this->setOperationViewRelativeDir('layouts/list/operation/');
		
	}
	
	
	protected function getItemList(): DataModel_Fetch_Instances
	{
		return EMailLayout::getList();
	}
	
	protected function getIdList(): array
	{
		$ids = EMailLayout::fetchIDs( $this->getFilterWhere() );
		$ids->getQuery()->setOrderBy( $this->getQueryOrderBy() );
		
		return $ids->toArray();
	}
	
	public function itemGetter( int|string $id ): mixed
	{
		return EMailLayout::get( (string)$id );
	}
}