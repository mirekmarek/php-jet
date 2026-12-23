<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetStudioModule\Bases;

use Jet\Form;
use Jet\Form_Field_Hidden;
use Jet\Http_Headers;
use Jet\Tr;
use Jet\UI_messages;


class Handler_SortLocales
{
	
	protected static ?Form $form = null;
	
	
	public static function getForm(): Form
	{
		if( !static::$form ) {
			$base = Main::getCurrentBase();
			
			$locale_field = new Form_Field_Hidden( 'locales', ''  );
			$locale_field->setDefaultValue( implode( ',', $base->getLocales( true ) ) );
			
			$form = new Form( 'sort_locales_form', [$locale_field] );
			$form->setAction( Main::getActionUrl( 'locale_sort' ) );
			
			static::$form = $form;
		}
		
		return static::$form;
	}
	
	public static function handle(): bool
	{
		if(!Main::getCurrentBase()) {
			return false;
		}
		
		$form = static::getForm();
		
		if(
			$form->catchInput() &&
			$form->validate()
		) {
			$locales = explode( ',', $form->getField( 'locales' )->getValue() );
			
			Main::getCurrentBase()->sortLocales( $locales );
			
			if( Main::saveBase() ) {
				UI_messages::success( Tr::_( 'Saved ...' ) );
				Http_Headers::reload( [], ['action'] );
			}
			
			return true;
		}
		
		return false;
	}
	
	

}