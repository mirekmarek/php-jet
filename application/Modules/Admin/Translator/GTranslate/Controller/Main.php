<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\Translator\GTranslate;

use Jet\AJAX;
use Jet\Http_Request;
use Jet\Locale;
use Jet\MVC_Controller_Default;
use Jet\Tr;
use Throwable;


class Controller_Main extends MVC_Controller_Default
{
	protected function getLocale( string $key ) : ?Locale
	{
		$POST = Http_Request::POST();
		
		$locale = $POST->getString( $key.'_locale', default_value: '' );
		$locale = $locale ? new Locale( $locale ) : null;
		
		return $locale??null;
	}
	
	public function default_Action() : void
	{
		/** @var Main $translator */
		$translator = $this->module;
		
		$from_locale = $this->getLocale('from');
		$to_locale = $this->getLocale('to');
		
		if(!$from_locale) {
			AJAX::operationResponse(false, data: ['error_message' => Tr::_('Unknown locale: from')]);
		}
		
		if(!$to_locale) {
			AJAX::operationResponse(false, data: ['error_message' => Tr::_('Unknown locale: to')]);
		}
		
		$POST = Http_Request::POST();
		$text = $POST->getRaw('text', default_value: '');
		$translation = '';
		if($text) {
			try {
				$translation = $translator->translateText( $from_locale, $to_locale, $text );
			} catch( Throwable $e ) {
				AJAX::operationResponse(false, data: [
					'error_message' =>
						Tr::_('Error during translation: %ERROR%', data: ['ERROR' => $e->getMessage()])
				]);
			}
		}
		
		
		AJAX::operationResponse(true, data: ['translation' => $translation]);
	}
}