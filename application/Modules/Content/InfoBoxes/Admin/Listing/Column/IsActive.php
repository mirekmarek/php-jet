<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Content\InfoBoxes\Admin;

use JetApplication\Admin_CRUD_Listing_Column_Localized_Bool;
use JetApplication\Entity_IsLocalized_Item_Interface;
use JetApplicationModule\Content\InfoBoxes\Entity\InfoBox_Localized;

class Listing_Column_IsActive extends Admin_CRUD_Listing_Column_Localized_Bool
{
	public const KEY = 'is_active';
	protected string $title = 'Is active';
	
	protected function getState( Entity_IsLocalized_Item_Interface $item ): ?bool
	{
		/** @var InfoBox_Localized $item */
		return $item->getIsActive();
	}
	
}