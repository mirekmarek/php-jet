<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\InfoBoxes\Admin;

use Jet\DataListing_Export_CSV;

class Listing_Export_CSV extends DataListing_Export_CSV
{
	protected function generateFileName(): string
	{
		return 'info_boxes_'.date('Ynd_His').'.csv';
	}
	
}