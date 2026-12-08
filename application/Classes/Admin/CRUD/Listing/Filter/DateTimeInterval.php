<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Filter_DateTimeInterval;

abstract class Admin_CRUD_Listing_Filter_DateTimeInterval extends DataListing_Filter_DateTimeInterval
{
	public function renderForm() : string
	{
		return Application_Service_Admin::DataListingUI()->renderListingFilter( $this );
	}
}