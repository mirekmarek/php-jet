<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Operation;
use Jet\Tr;
use Jet\UI;
use Jet\UI_button;

abstract class Admin_CRUD_Listing_Operation_Common extends DataListing_Operation
{
	
	protected string $button_label;
	
	protected string $button_class = UI_button::CLASS_PRIMARY;
	protected string $button_icon = '';
	
	public function renderForm() : string
	{
		return Application_Service_Admin::DataListingUI()->renderListingOperationForm(
			operation: $this,
			confimation_button: UI::button( Tr::_( $this->button_label ) )
				->setClass( $this->button_class )
				->setIcon( $this->button_icon )
				->setType(UI_button::TYPE_SUBMIT)
		);
	}
}