<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\EMailService;

use JetApplication\Admin_CRUD_Listing_Column_SimpleText;

class EMailTemplateText_Listing_Column_Sender extends Admin_CRUD_Listing_Column_SimpleText
{
	public const KEY = 'sender';
	protected string $title = 'Sender';
	
	protected function getText( mixed $item ): string
	{
		/** @var EMailTemplateText $item */
		return $item->getSenderName().'<br>'.$item->getSenderEmail();
	}
	
	public function getOrderByAsc() : array
	{
		return ['sender_name', 'sender_email'];
	}
	
	public function getOrderByDesc() : array
	{
		return ['-sender_name', '-sender_email'];
	}
	
}