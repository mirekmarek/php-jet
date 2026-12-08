<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Data_DateTime;
use Jet\DataListing_Column;
use Jet\Locale;

abstract class Admin_CRUD_Listing_Column_DateTime extends DataListing_Column
{
	abstract protected function getValue( mixed $item) : ?Data_DateTime;
	
	
	protected function getURL( mixed $item ) : string|false
	{
		return $this->listing->getItemEditURL( $item );
	}
	
	public function render( mixed $item ) : string
	{
		return Locale::dateAndTime( $this->getValue( $item ) );
		
	}
	
	public function getExportHeader(): string
	{
		return $this->getTitle();
	}
	
	public function getExportData( mixed $item ): string
	{
		$v = $this->getValue( $item );
		
		return $v?$v->format('Y-m-d H:i:s'):'';
	}
}