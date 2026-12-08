<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Logger;

use Jet\DataListing_Export_CSV;

class Listing_Export_CSV extends DataListing_Export_CSV
{
	protected function generateFileName(): string
	{
		return 'events_admin_'.date('Ynd_His').'.csv';
	}
	
}