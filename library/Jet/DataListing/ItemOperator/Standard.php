<?php
/**
 *
 * @copyright Copyright (c) 2011-2022 Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

class DataListing_ItemOperator_Standard extends DataListing_ItemOperator
{
	protected MVC_Controller_Router_Interface $router;
	
	public function __construct( MVC_Controller_Router_Interface $router )
	{
		$this->router = $router;
	}
	
	public function getEditURL( DataModel|int|string $item_or_id ): string|false
	{
		return $this->router->action( 'edit' )->URI( $this->getId($item_or_id) );
	}
	
	public function getDeleteURL( DataModel|int|string $item_or_id ): string|false
	{
		return $this->router->action( 'delete' )->URI( $this->getId($item_or_id) );
	}
	
	public function userCanEdit(): bool
	{
		return $this->router->action('edit')->authorize();
	}
	
	public function userCanDelete(): bool
	{
		return $this->router->action('delete')->authorize();
	}
}