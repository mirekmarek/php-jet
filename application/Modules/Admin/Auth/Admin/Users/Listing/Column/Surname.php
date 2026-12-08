<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Admin\Auth\Admin\Users;

use JetApplicationModule\Admin\Auth\Entity\Administrator;

use JetApplication\Admin_CRUD_Listing_Column_StandardLink;

class Listing_Column_Surname extends Admin_CRUD_Listing_Column_StandardLink
{
	public const KEY = 'surname';
	protected string $title = 'Surname';
	
	
	protected function getText( mixed $item ): string
	{
		/** @var Administrator $item */
		return $item->getSurname();
	}
}