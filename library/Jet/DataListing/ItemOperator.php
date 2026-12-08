<?php
/**
 *
 * @copyright Copyright (c) 2011-2022 Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


abstract class DataListing_ItemOperator
{
	public function getId( DataModel|int|string $item_or_id ) : string|false
	{
		if(!$item_or_id) {
			return false;
		}
		
		if( $item_or_id instanceof DataModel ) {
			return $item_or_id->getIDController()->toString();
		}
		
		return (string)$item_or_id;
	}
	
	abstract public function getEditURL( DataModel|int|string $item_or_id ) : string|false;
	abstract public function getDeleteURL( DataModel|int|string $item_or_id ) : string|false;
	abstract public function userCanEdit() : bool;
	abstract public function userCanDelete() : bool;
}