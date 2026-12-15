<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Content\Articles\Admin;

use JetApplication\Admin_CRUD_Listing_Column_Localized_Bool;
use JetApplication\Entity_IsLocalized_Interface;
use JetApplication\Entity_IsLocalized_Item_Interface;
use JetApplicationModule\Content\Articles\Entity\Article;
use JetApplicationModule\Content\Articles\Entity\Article_Localized;

class Listing_Column_IsActive extends Admin_CRUD_Listing_Column_Localized_Bool
{
	public const KEY = 'is_active';
	protected string $title = 'Is active';
	protected string|Entity_IsLocalized_Interface $entity_class_name = Article::class;
	
	/**
	 * @param Article_Localized $item
	 * @return ?bool
	 */
	protected function getState( Entity_IsLocalized_Item_Interface $item ): ?bool
	{
		return $item->getIsActive();
	}
	
}