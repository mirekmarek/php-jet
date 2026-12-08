<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Web\Auth\Admin\Roles;


use JetApplication\Admin_CRUD_Listing_Column_StandardLink;
use JetApplicationModule\Web\Auth\Entity\Role;

class Listing_Column_Name extends Admin_CRUD_Listing_Column_StandardLink
{
	public const KEY = 'name';
	protected string $title = 'Name';
	
	protected function getText( mixed $item ): string
	{
		/** @var Role $item */
		return $item->getName();
	}
}