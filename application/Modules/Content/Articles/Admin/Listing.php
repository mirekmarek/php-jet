<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Articles\Admin;

use JetApplicationModule\Content\Articles\Entity\Article;
use Jet\DataListing;
use Jet\DataModel_Fetch_Instances;

/**
 *
 */
class Listing extends DataListing
{
	
	public function __construct()
	{
		$this->addColumn( new Listing_Column_IternalName() );
		$this->addColumn( new Listing_Column_IternalDescription() );
		$this->addColumn( new Listing_Column_IsActive() );
		$this->addColumn( new Listing_Column_Title() );
		$this->addColumn( new Listing_Column_DateTime() );
		
		$this->addFilter( new Listing_Filter_Search() );
		
		$this->addOperation( new Listing_Operation_Delete() );
		
		$this->addExport( new Listing_Export_CSV() );
	}
	
	
	protected function getItemList(): DataModel_Fetch_Instances
	{
		return Article::fetchInstances(
			/*
			load_filter: [
				'-article.',
				'article.internal_name',
				'article.internal_description',
				'article_localized.text',
				'article_localized.title',
			]
			*/
		);
	}
	
	protected function getIdList(): array
	{
		$ids = Article::fetchIDs( $this->getFilterWhere() );
		$ids->getQuery()->setOrderBy( $this->getQueryOrderBy() );
		
		return $ids->toArray();
	}
	
	public function itemGetter( int|string $id ): mixed
	{
		return Article::get( (string)$id );
	}
}