<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\UI;

use Closure;
use Jet\Application_Module;
use Jet\Auth;
use Jet\Factory_MVC;
use Jet\Form;
use Jet\Http_Headers;
use Jet\Http_Request;
use Jet\Locale;
use Jet\MVC;
use Jet\MVC_View;
use Jet\SysConf_Jet_Form;
use Jet\SysConf_Jet_UI;
use Jet\Tr;
use JetApplication\Admin_Form_Field_ImageSelect;
use JetApplication\Admin_Form_Field_WYSIWYG;
use JetApplication\Application_Admin;
use JetApplication\Entity_Interface;
use JetApplication\Application_Service_Admin_DataListingUI;
use JetApplication\Application_Service_Admin_UI;
use JetApplication\Entity_IsLocalized_Interface;


class Main extends Application_Module implements Application_Service_Admin_UI
{
	public function initUI() : void
	{
		$this->handleLocaleSwitch();
		
		MVC::getBase()->setLayoutsPath( $this->getModuleManifest()->getModuleDir().'layouts/' );
		
		SysConf_Jet_UI::setViewsDir( $this->getViewsDir() . 'ui/' );
		SysConf_Jet_Form::setDefaultViewsDir( $this->getViewsDir() . 'form/' );
		
		Admin_Form_Field_ImageSelect::register();
		Admin_Form_Field_WYSIWYG::register();
		
		$GET = Http_Request::GET();
		
		if( $GET->exists( 'logout' ) ) {
			Auth::getController()->logout();
			
			Http_Headers::reload( unset_GET_params: ['logout'] );
		}
		
	}
	
	
	public function handleLocaleSwitch(): void
	{
		$base = Application_Admin::getBase();
		$avl_locales = Application_Admin::getAvlLovales();
		$default_locale = array_values($avl_locales)[0];
		
		$cookie_name = 'adm_locale';
		
		$setCookie = function( Locale $locale ) use ($cookie_name, $base) : void {
			$URL = 'https://'.$base->getLocalizedData( $base->getDefaultLocale() )->getDefaultURL();
			
			$URL = parse_url( $URL );
			
			setcookie(
				name: $cookie_name,
				value: $locale->toString(),
				expires_or_options: time()+(86400*365*10),
				path: '/', //$URL['path'],
				domain: ($URL['host']??'')
			);
			$_COOKIE[$cookie_name] = $locale->toString();
		};
		
		
		
		if(
			!isset($_COOKIE[$cookie_name]) ||
			!isset($avl_locales[$_COOKIE[$cookie_name]])
		) {
			
			$setCookie( $default_locale );
		}
		
		$GET = Http_Request::GET();
		if( $GET->exists( 'set_locale' ) ) {
			$selected_locale = $GET->getString('set_locale', default_value:  $default_locale->toString(), valid_values: array_keys($avl_locales));
			$selected_locale = new Locale( $selected_locale );
			
			$setCookie( $selected_locale );
			
			Http_Headers::reload( unset_GET_params: ['set_locale'] );
		}
		
		$selected_locale_str = $_COOKIE[$cookie_name];
		$selected_locale = new Locale($selected_locale_str);
		
		Application_Admin::setCurrentLocale( $selected_locale );
	}
	
	
	public function renderMainMenu() : string
	{
		return Tr::setCurrentDictionaryTemporary(
			dictionary: $this->module_manifest->getName(),
			action: function() {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				return $view->render('main_menu');
			}
		);
	}
	
	public function renderMainNavigation() : string
	{
		return Tr::setCurrentDictionaryTemporary(
			dictionary: $this->module_manifest->getName(),
			action: function() {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				return $view->render('main-navigation');
			}
		);
	}
	
	public function renderSelectLocale() : string
	{
		return Tr::setCurrentDictionaryTemporary(
			dictionary: $this->module_manifest->getName(),
			action: function() {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				return $view->render('select-locale');
			}
		);
	}
	
	public function renderBreadcrumbNavigation() : string
	{
		return Tr::setCurrentDictionaryTemporary(
			dictionary: $this->module_manifest->getName(),
			action: function() {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				return $view->render('breadcrumb_navigation');
			}
		);
	}
	
	public function renderMessages() : string
	{
		return Tr::setCurrentDictionaryTemporary(
			dictionary: $this->module_manifest->getName(),
			action: function() {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				return $view->render('messages');
			}
		);
	}

	
	public function renderMainElements() : string
	{
		$this->requireModuleJavascript('main.js');
		$this->requireModuleCSS('main.css');
		
		return Tr::setCurrentDictionaryTemporary(
			dictionary: $this->module_manifest->getName(),
			action: function() {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				return $view->render('main-elements');
			}
		);
		
		
	}
	
	public function renderDeleteConfirmation(
		Entity_Interface $item,
		?Application_Service_Admin_DataListingUI $listing_ui = null
	) : string
	{
		$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		$view->setVar('item', $item);
		$view->setVar('listing_ui', $listing_ui);
		
		return $view->render('delete-confirmation');
	}
	
	public function renderEditToolber( MVC_View $view ) : string
	{
		$_view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		$_view->setVar('item', $view->getRaw('item') );
		$_view->setVar('form', $view->getRaw('form') );
		$_view->setVar('listing_ui', $view->getRaw('listing_ui') );
		
		
		return $_view->render('edit-toolbar');
	}
	
	/**
	 * @param array<Locale> $locales
	 * @param Form $form
	 * @param Closure $localized_data_renderer
	 * @param Locale|null $selected_locale
	 * @return string
	 */
	public function renderLocalized(
		array $locales,
		Form $form,
		Closure $localized_data_renderer,
		?Locale $selected_locale=null
	) : string
	{
		if($selected_locale===null) {
			$selected_locale = $_COOKIE['selected_locale']??null;
			if($selected_locale) {
				$selected_locale = new Locale($selected_locale);
			}
		}
		
		$this->requireModuleJavascript('localized-block.js');
		
		$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		$view->setVar('locales', $locales);
		$view->setVar('form', $form);
		$view->setVar('localized_data_renderer', $localized_data_renderer);
		$view->setVar('selected_locale', $selected_locale);
		
		return $view->render('localized');
	}
	
	public function renderLocalizedPreviewIcon( Entity_IsLocalized_Interface $item ) : string
	{
		$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		$view->setVar('item', $item);
		
		return $view->render('localized-preview-icon');
		
	}
}