<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Content\InfoBoxes\Admin;

use JetApplication\Admin_CRUD_Listing_Column_StandardLink;
use JetApplicationModule\Content\InfoBoxes\Entity\InfoBox;

class Listing_Column_InternalName extends Admin_CRUD_Listing_Column_StandardLink
{
	public const KEY = 'internal_name';
	protected string $title = 'Internal name';
	
	
	protected function getText( mixed $item ): string
	{
		/** @var InfoBox $item  */
		return $item->getInternalName();
	}
}