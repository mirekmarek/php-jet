<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Logger;

use Jet\MVC;
use JetApplication\Admin_CRUD_Listing_Column_SimpleText;

class Listing_Column_Base extends Admin_CRUD_Listing_Column_SimpleText
{
	public const KEY = 'base_id';
	protected string $title = 'Base';
	
	
	protected function getText( mixed $item ): string
	{
		/** @var Event $item */
		return MVC::getBase($item->getBaseId())?->getName();
	}
	
	public function getExportData( mixed $item ) : string
	{
		/** @var Event $item */
		return $item->getBaseId();
	}
}