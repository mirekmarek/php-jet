<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Content\Articles\Admin;

use JetApplication\Admin_CRUD_Listing_Column_SimpleText;
use JetApplicationModule\Content\Articles\Entity\Article;

class Listing_Column_InternalDescription extends Admin_CRUD_Listing_Column_SimpleText
{
	public const KEY = 'internal_description';
	protected string $title = 'Internal description';
	
	
	protected function getText( mixed $item ): string
	{
		/** @var Article $item  */
		return $item->getInternalDescription();
	}
	
	public function getDisallowSort() : bool
	{
		return true;
	}
}