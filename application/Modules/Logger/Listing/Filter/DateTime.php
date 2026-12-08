<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Logger;

use JetApplication\Admin_CRUD_Listing_Filter_DateTimeInterval;

class Listing_Filter_DateTime extends Admin_CRUD_Listing_Filter_DateTimeInterval {
	
	public const KEY = 'date_time';
	protected string $title = 'Date range';

	
	public function generateWhere(): void
	{
		if( $this->date_time_from ) {
			$this->listing->addFilterWhere( [
				'date_time >=' => $this->date_time_from,
			] );
		}
		
		if( $this->date_time_till ) {
			$this->listing->addFilterWhere( [
				'date_time <=' => $this->date_time_till,
			] );
		}
	}
}