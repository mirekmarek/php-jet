<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\Auth\Admin\Users;

use Jet\DataModel;
use JetApplication\Admin_CRUD_Listing;
use JetApplication\Entity_Interface;
use JetApplicationModule\Admin\Auth\Entity\Administrator;


class Listing extends Admin_CRUD_Listing
{
	protected static string|DataModel|Entity_Interface $entity_class = Administrator::class;
	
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
}