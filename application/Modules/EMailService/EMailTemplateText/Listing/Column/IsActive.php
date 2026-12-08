<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\EMailService;

use JetApplication\Admin_CRUD_Listing_Column_Bool;

class EMailTemplateText_Listing_Column_IsActive extends Admin_CRUD_Listing_Column_Bool
{
	public const KEY = 'is_active';
	protected string $title = 'Is active';
	
	
	protected function getState( mixed $item ): ?bool
	{
		/** @var EMailTemplateText $item */
		return $item->getIsActive();
	}
}