<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Filter_Search;

abstract class Admin_CRUD_Listing_Filter_Search extends DataListing_Filter_Search
{
	public const KEY = 'search';
	
	public function renderForm() : string
	{
		return $this->form_fields['search']->input()->render();
	}
}