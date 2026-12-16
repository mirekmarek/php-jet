<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Articles\Admin;

use Jet\DataModel;
use JetApplication\Admin_CRUD_Listing;
use JetApplication\Entity_Interface;
use JetApplicationModule\Content\Articles\Entity\Article;


class Listing extends Admin_CRUD_Listing
{
	protected static string|DataModel|Entity_Interface $entity_class = Article::class;
	
	public function __construct()
	{
		$this->addColumn( new Listing_Column_InternalName() );
		$this->addColumn( new Listing_Column_InternalDescription() );
		$this->addColumn( new Listing_Column_IsActive() );
		$this->addColumn( new Listing_Column_Title() );
		$this->addColumn( new Listing_Column_DateTime() );
		
		$this->addFilter( new Listing_Filter_Search() );
		$this->addFilter( new Listing_Filter_IsActive() );
		
		$this->addOperation( new Listing_Operation_Delete() );
		
		$this->addExport( new Listing_Export_CSV() );
	}
	
}