<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Admin\Auth\Admin\Roles;

use JetApplication\Admin_CRUD_Listing_Column_SimpleText;

use JetApplicationModule\Admin\Auth\Entity\Role;

class Listing_Column_Description extends Admin_CRUD_Listing_Column_SimpleText
{
	public const KEY = 'description';
	protected string $title = 'Description';
	
	protected function getText( mixed $item ): string
	{
		/** @var Role $item */
		return $item->getDescription();
	}
}