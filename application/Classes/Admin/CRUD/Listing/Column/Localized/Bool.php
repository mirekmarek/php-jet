<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Tr;
use Jet\UI;
use Jet\UI_badge;

abstract class Admin_CRUD_Listing_Column_Localized_Bool extends Admin_CRUD_Listing_Column_Localized
{
	protected string $yes_ui = 'Yes';
	protected string $yes_ui_class = UI_badge::SUCCESS;
	protected string $yes_export = 'Yes';
	
	protected string $no_ui = 'No';
	protected string $no_ui_class = UI_badge::DANGER;
	protected string $no_export = 'No';
	
	abstract protected function getState( Entity_IsLocalized_Item_Interface $item ) : ?bool;
	
	protected function getText( Entity_IsLocalized_Item_Interface $item ): string
	{
		$state = $this->getState($item);
		
		if($state===null) {
			return '';
		}
		
		if( $state ) {
			return UI::badge( $this->yes_ui_class, Tr::_($this->yes_ui) );
		} else {
			return UI::badge( $this->no_ui_class, Tr::_($this->no_ui) );
		}

	}
	
	protected function getExportText( Entity_IsLocalized_Item_Interface $item ) : string
	{
		$state = $this->getState($item);
		if($state===null) {
			return '';
		}
		
		return $state ? $this->yes_export : $this->no_export;
	}
	
	
}