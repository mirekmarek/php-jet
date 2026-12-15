<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Content\Articles\Admin;

use Jet\Data_DateTime;
use JetApplication\Admin_CRUD_Listing_Column_Localized_DateTime;
use JetApplication\Entity_IsLocalized_Interface;
use JetApplication\Entity_IsLocalized_Item_Interface;
use JetApplicationModule\Content\Articles\Entity\Article;
use JetApplicationModule\Content\Articles\Entity\Article_Localized;

class Listing_Column_DateTime extends Admin_CRUD_Listing_Column_Localized_DateTime
{
	public const KEY = 'date_time';
	protected string $title = 'Date and time';
	protected string|Entity_IsLocalized_Interface $entity_class_name = Article::class;
	
	
	/**
	 * @param Article_Localized $item
	 * @return Data_DateTime|null
	 */
	protected function getDateTime( Entity_IsLocalized_Item_Interface $item ): ?Data_DateTime
	{
		return $item->getDateTime();
	}
}