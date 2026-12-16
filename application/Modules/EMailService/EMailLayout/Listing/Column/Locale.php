<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\EMailService;

use Jet\Locale;
use JetApplication\Admin_CRUD_Listing_Column_Locale;

class EMailLayout_Listing_Column_Locale extends Admin_CRUD_Listing_Column_Locale
{
	public const KEY = 'locale';
	protected string $title = 'Locale';
	
	
	protected function getLocale( mixed $item ): ?Locale
	{
		/** @var EMailLayout $item */
		return $item->getLocale();
	}
	
}