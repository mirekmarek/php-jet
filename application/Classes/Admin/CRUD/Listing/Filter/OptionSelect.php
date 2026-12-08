<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Filter_OptionSelect;

abstract class Admin_CRUD_Listing_Filter_OptionSelect extends DataListing_Filter_OptionSelect
{
	public const KEY = 'search';
	
	public function renderForm() : string
	{
		return Application_Service_Admin::DataListingUI()->renderListingFilter( filter: $this );
	}
}