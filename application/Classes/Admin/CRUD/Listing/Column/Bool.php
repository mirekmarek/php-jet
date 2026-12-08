<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Column;
use Jet\Tr;
use Jet\UI;
use Jet\UI_badge;

abstract class Admin_CRUD_Listing_Column_Bool extends DataListing_Column
{
	protected string $yes_ui = 'Yes';
	protected string $no_ui = 'No';
	protected string $yes_export = 'Yes';
	protected string $no_export = 'No';
	
	abstract protected function getState(  mixed $item ) : ?bool;
	
	public function render( mixed $item ) : string
	{
		$state = $this->getState($item);
		if($state===null) {
			return '';
		}
		
		if($item->getIsActive()) {
			return UI::badge( UI_badge::SUCCESS, Tr::_($this->yes_ui) );
		} else {
			return UI::badge( UI_badge::DANGER, Tr::_($this->no_ui) );
		}
		
	}
	
	public function getExportHeader(): string
	{
		return $this->getTitle();
	}
	
	public function getExportData( mixed $item ): string
	{
		$state = $this->getState($item);
		if($state===null) {
			return '';
		}
		
		return $state ? $this->yes_export : $this->no_export;
	}
}