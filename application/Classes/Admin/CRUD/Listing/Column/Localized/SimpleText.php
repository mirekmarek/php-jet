<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

abstract class Admin_CRUD_Listing_Column_Localized_SimpleText extends Admin_CRUD_Listing_Column_Localized
{
	protected function getURL( mixed $item ) : string|false
	{
		return $this->listing->getItemEditURL( $item );
	}
	
}