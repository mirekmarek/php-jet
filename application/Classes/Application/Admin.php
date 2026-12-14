<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\EMail_Template;
use Jet\Locale;
use Jet\Logger;
use Jet\MVC;
use Jet\MVC_Base_Interface;
use Jet\MVC_Page_Interface;
use Jet\MVC_Router;
use Jet\Auth;
use Jet\SysConf_Jet_ErrorPages;
use Jet\Tr;

/**
 *
 */
class Application_Admin
{
	public static function getBaseId(): string
	{
		return 'admin';
	}

	public static function getBase(): MVC_Base_Interface
	{
		return MVC::getBase( static::getBaseId() );
	}
	
	/**
	 * @return array<string,Locale>
	 */
	public static function getAvlLovales() : array
	{
		$base = static::getBase();
		$_avl = $base->getLocalizedData( $base->getDefaultLocale() )->getParameter('avl_locales', default_value: $base->getDefaultLocale()->toString() );
		$_avl = explode(',', $_avl);
		
		$avl = [];
		
		foreach( $_avl as $locale_str ) {
			$locale = new Locale( $locale_str );
			$avl[$locale_str] = $locale;
		}
		
		return $avl;
	}
	
	public static function setCurrentLocale( Locale $selected_locale ) : void
	{
		Locale::setCurrentLocale( $selected_locale );
		Tr::setCurrentLocale( $selected_locale );
	}
	
	public static function getHomePage(): MVC_Page_Interface
	{
		return MVC::getHomePage(
			locale: Application_Admin::getBase()->getDefaultLocale(),
			base_id: Application_Admin::getBaseId(),
		);
	}
	
	public static function init( MVC_Router $router ): void
	{
		Logger::setLogger( Application_Service_Admin::Logger() );
		Auth::setController( Application_Service_Admin::AuthController() );
		
		EMail_Template::setService( Application_Service_General::EMailTemplateService() );
		SysConf_Jet_ErrorPages::setErrorPagesDir( $router->getBase()->getPagesDataPath( $router->getLocale() ) );
		
		Application_Service_Admin::UI()->initUI();
	}
	
	
}