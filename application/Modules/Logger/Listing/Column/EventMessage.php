<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Logger;

use JetApplication\Admin_CRUD_Listing_Column_SimpleText;

class Listing_Column_EventMessage extends Admin_CRUD_Listing_Column_SimpleText
{
	public const KEY = 'event_message';
	protected string $title = 'Event message';
	
	
	protected function getText( mixed $item ): string
	{
		/** @var Event $item */
		return $item->getEventMessage();
	}
	
}

