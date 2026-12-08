<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Web\Auth\Admin\Users;

use JetApplicationModule\Web\Auth\Entity\Visitor;

use JetApplication\Admin_CRUD_Listing_Column_StandardLink;

class Listing_Column_FirstName extends Admin_CRUD_Listing_Column_StandardLink
{
	public const KEY = 'first_name';
	protected string $title = 'First name';
	
	
	protected function getText( mixed $item ): string
	{
		/** @var Visitor $item */
		return $item->getFirstName();
	}
}