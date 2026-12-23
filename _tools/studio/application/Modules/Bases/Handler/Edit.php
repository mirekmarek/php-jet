<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetStudioModule\Bases;

use Jet\Http_Headers;
use Jet\Tr;
use Jet\UI_messages;

class Handler_Edit {
	public static function handle() : void
	{
		$base = Main::getCurrentBase();
		
		if($base->getEditForm()->catchInput()) {
			if( $base->catchEditForm() ) {
				if( Main::saveBase() ) {
					UI_messages::success( Tr::_( 'Saved ...' ) );
				}
				
				Http_Headers::reload( [], ['action'] );
				
			} else {
				UI_messages::danger(
					Tr::_( 'There are some problems ... Please check the form.' )
				);
			}
		}
		
	}
}