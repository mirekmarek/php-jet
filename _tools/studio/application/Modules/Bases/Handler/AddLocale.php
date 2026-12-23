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
use Jet\Locale;
use Jet\MVC_Base_LocalizedData_Interface;
use Jet\Tr;
use Jet\UI_messages;

class Handler_AddLocale
{
	
	protected static ?Form $form = null;
	
	
	public static function getForm(): Form
	{
		if( !static::$form ) {
			$locale_field = new Form_Field_Hidden( 'locale' );
			
			$form = new Form( 'add_locale_form', [$locale_field] );
			$form->setAction( Main::getActionUrl( 'locale_add' ) );
			
			static::$form = $form;
		}
		
		return static::$form;
	}
	
	public static function handle(): MVC_Base_LocalizedData_Interface|bool
	{
		if(!Main::getCurrentBase()) {
			return false;
		}
		
		$form = static::getForm();
		
		if(
			$form->catchInput() &&
			$form->validate()
		) {
			$locale = $form->getField( 'locale' )->getValue();
			
			if( $locale ) {
				$base = Main::getCurrentBase();
				
				$URL = $base->getLocalizedData( $base->getDefaultLocale() )->getURLs()[0];
				$URL = rtrim($URL, '/');
				$URL .= '/'.$locale;
				
				$locale = new Locale( $locale );
				$ld = $base->addLocale( $locale );
				$ld->setIsActive( false );
				$ld->setURLs([ $URL ]);
				
				$base->createLocale( $locale );
				
				if( Main::saveBase() ) {
					$locale = new Locale( Handler_AddLocale::getForm()->getField( 'locale' )->getValue() );
					
					UI_messages::success( Tr::_( 'Locale <b>%locale%</b> has been added', [
						'locale' => $locale->getName()
					] ) );
					
					Http_Headers::reload( [], ['action'] );
				}
				
			}
		}
		
		return false;
	}
	
}