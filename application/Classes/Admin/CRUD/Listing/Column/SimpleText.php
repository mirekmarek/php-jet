<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Column;

abstract class Admin_CRUD_Listing_Column_SimpleText extends DataListing_Column
{
	abstract protected function getText(  mixed $item ) : string;
	
	protected function getURL( mixed $item ) : string|false
	{
		return $this->listing->getItemEditURL( $item );
	}
	
	
	public function render( mixed $item ) : string
	{
		return nl2br($this->getText( $item ));
		
	}
	
	public function getExportHeader(): null|string|array
	{
		return $this->getTitle();
	}
	
	public function getExportData( mixed $item ): float|int|bool|string|array|object
	{
		return $this->getText( $item );
	}
}