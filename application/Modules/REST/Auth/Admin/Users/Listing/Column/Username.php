<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\REST\Auth\Admin\Users;

use JetApplicationModule\REST\Auth\Entity\APIUser;

use JetApplication\Admin_CRUD_Listing_Column_StandardLink;

class Listing_Column_Username extends Admin_CRUD_Listing_Column_StandardLink
{
	public const KEY = 'username';
	protected string $title = 'Username';
	
	protected function getText( mixed $item ): string
	{
		/** @var APIUser $item */
		return $item->getUsername();
	}
}