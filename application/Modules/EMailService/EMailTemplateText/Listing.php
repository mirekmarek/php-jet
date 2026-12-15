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
class EMailTemplateText_Listing extends DataListing
{
	
	public function __construct()
	{
		$this->addColumn( new EMailTemplateText_Listing_Column_Locale() );
		$this->addColumn( new EMailTemplateText_Listing_Column_IsActive() );
		$this->addColumn( new EMailTemplateText_Listing_Column_InternalName() );
		$this->addColumn( new EMailTemplateText_Listing_Column_ClassName() );
		$this->addColumn( new EMailTemplateText_Listing_Column_Specification() );
		$this->addColumn( new EMailTemplateText_Listing_Column_Sender() );
		
		
		$this->addFilter( new EMailTemplateText_Listing_Filter_Search() );
		$this->addFilter( new EMailTemplateText_Listing_Filter_Locale() );
		$this->addFilter( new EMailTemplateText_Listing_Filter_Class() );
		$this->addFilter( new EMailTemplateText_Listing_Filter_IsActive() );
		
		$this->addOperation( new EMailTemplateText_Listing_Operation_SetSender() );
		$this->addOperation( new EMailTemplateText_Listing_Operation_SetLayout() );
		
		$this->setColumnViewRelativeDir('templates/list/column/');
		$this->setFilterViewRelativeDir('templates/list/filter/');
		$this->setOperationViewRelativeDir('templates/list/operation/');
		
		
	}
	
	
	protected function getItemList(): DataModel_Fetch_Instances
	{
		return EMailTemplateText::getList();
	}
	
	protected function getIdList(): array
	{
		$ids = EMailTemplateText::fetchIDs( $this->getFilterWhere() );
		$ids->getQuery()->setOrderBy( $this->getQueryOrderBy() );
		
		return $ids->toArray();
	}
	
	public function itemGetter( int|string $id ): mixed
	{
		return EMailTemplateText::get( (string)$id );
	}
}