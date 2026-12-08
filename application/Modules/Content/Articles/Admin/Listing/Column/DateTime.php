<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Content\Articles\Admin;

use Jet\Data_DateTime;
use JetApplication\Admin_CRUD_Listing_Column_DateTime;
use JetApplicationModule\Content\Articles\Entity\Article;

class Listing_Column_DateTime extends Admin_CRUD_Listing_Column_DateTime
{
	public const KEY = 'date_time';
	protected string $title = 'Date and time';
	
	protected function getValue( mixed $item) : ?Data_DateTime
	{
		/** @var Article $item */
		return $item->getDateTime();
	}
}