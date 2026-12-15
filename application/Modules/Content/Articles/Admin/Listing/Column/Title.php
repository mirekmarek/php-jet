<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Content\Articles\Admin;

use JetApplication\Admin_CRUD_Listing_Column_Localized_SimpleText;
use JetApplication\Entity_IsLocalized_Interface;
use JetApplication\Entity_IsLocalized_Item_Interface;
use JetApplicationModule\Content\Articles\Entity\Article;
use JetApplicationModule\Content\Articles\Entity\Article_Localized;

class Listing_Column_Title extends Admin_CRUD_Listing_Column_Localized_SimpleText
{
	public const KEY = 'title';
	protected string $title = 'Title';
	protected string|Entity_IsLocalized_Interface $entity_class_name = Article::class;
	
	/**
	 * @param Article_Localized $item
	 * @return string
	 */
	protected function getText( Entity_IsLocalized_Item_Interface $item ): string
	{
		return $item->getTitle();
	}
	
}