<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\REST\Auth\Admin\Roles;

use Jet\DataModel;
use JetApplication\Admin_CRUD_Listing;
use JetApplicationModule\REST\Auth\Entity\Role;

use JetApplication\Entity_Interface;

class Listing extends Admin_CRUD_Listing
{
	protected static string|DataModel|Entity_Interface $entity_class = Role::class;
	
	public function __construct()
	{
		$this->addColumn( new Listing_Column_ID() );
		$this->addColumn( new Listing_Column_Name() );
		$this->addColumn( new Listing_Column_Description() );
		
		$this->setDefaultSort('+name');
		
		$this->addFilter( new Listing_Filter_Search() );
		
	}
}