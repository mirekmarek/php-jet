<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Column;
use Jet\Locale;
use Jet\UI;

abstract class Admin_CRUD_Listing_Column_Locale extends DataListing_Column
{
	abstract protected function getLocale(  mixed $item ) : ?Locale;
	
	public function render( mixed $item ) : string
	{
		$locale = $this->getLocale( $item );
		if(!$locale) {
			return '';
		}
		return UI::flag( $this->getLocale($item) ).' '.$locale->getName();
		
	}
	
	public function getExportHeader(): string
	{
		return $this->getTitle();
	}
	
	public function getExportData( mixed $item ): string
	{
		return $this->getLocale( $item )?->toString()??'';
	}
}