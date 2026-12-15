<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Data_DateTime;
use Jet\Locale;

abstract class Admin_CRUD_Listing_Column_Localized_DateTime extends Admin_CRUD_Listing_Column_Localized
{
	
	abstract protected function getDateTime( Entity_IsLocalized_Item_Interface $item ) : ?Data_DateTime;
	
	protected function getText( Entity_IsLocalized_Item_Interface $item ): string
	{
		return Locale::dateAndTime( $this->getDateTime($item) );
	}
	
	protected function getExportText( Entity_IsLocalized_Item_Interface $item ) : string
	{
		$date = $this->getDateTime($item);
		if(!$date) {
			return '';
		}
		return $date->format('Y-m-d H:i:s');
	}
	
}