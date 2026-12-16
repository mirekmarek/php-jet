<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Application_Module;
use Jet\Application_Service_List;
use Jet\Locale;
use Jet\MVC;
use Jet\MVC_Base_Interface;
use Jet\SysConf_Path;

class Application_Service_Web
{
	public const GROUP = 'Web';
	
	protected static ?Application_Service_List $list = null;
	
	public static function getList( ?MVC_Base_Interface $base = null, ?Locale $locale = null ): Application_Service_List
	{
		$base = $base ? : MVC::getBase();
		$locale = $locale ? : Locale::getCurrentLocale();
		
		if( !static::$list ) {
			static::$list = new Application_Service_List(
				SysConf_Path::getConfig() . 'services/' . $base->getId() . '_' . $locale . '.php',
				static::GROUP
			);
		}
		
		return static::$list;
	}
	
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_Web_Logger)|null
	 */
	public static function Logger( ?MVC_Base_Interface $base = null, ?Locale $locale = null ): null|Application_Module|Application_Service_Web_Logger
	{
		/** @phpstan-ignore return.type */
		return static::getList( $base, $locale )->get( Application_Service_Web_Logger::class );
	}
	
	/**
	 * @phpstan-return Application_Module&Application_Service_Web_Auth_Controller
	 */
	public static function AuthController( ?MVC_Base_Interface $base = null, ?Locale $locale = null ): Application_Module|Application_Service_Web_Auth_Controller
	{
		/** @phpstan-ignore return.type */
		return static::getList( $base, $locale )->get( Application_Service_Web_Auth_Controller::class );
	}
	
	/**
	 * @phpstan-return Application_Module&Application_Service_Web_Auth_LoginModule
	 */
	public static function AuthLoginModule( ?MVC_Base_Interface $base = null, ?Locale $locale = null ): Application_Module|Application_Service_Web_Auth_LoginModule
	{
		/** @phpstan-ignore return.type */
		return static::getList( $base, $locale )->get( Application_Service_Web_Auth_LoginModule::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_Web_CookieConsent)|null
	 */
	public static function CookieConsent( ?MVC_Base_Interface $base = null, ?Locale $locale = null ): Application_Module|Application_Service_Web_CookieConsent|null
	{
		/** @phpstan-ignore return.type */
		return static::getList( $base, $locale )->get( Application_Service_Web_CookieConsent::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_Web_Analytics_Manager)|null
	 */
	public static function Analytics( ?MVC_Base_Interface $base = null, ?Locale $locale = null ): Application_Module|Application_Service_Web_Analytics_Manager|null
	{
		/** @phpstan-ignore return.type */
		return static::getList( $base, $locale )->get( Application_Service_Web_Analytics_Manager::class );
	}
	
	/**
	 * @phpstan-return Application_Module&Application_Service_Web_UI
	 */
	public static function UI( ?MVC_Base_Interface $base = null, ?Locale $locale = null ): Application_Module|Application_Service_Web_UI
	{
		/** @phpstan-ignore return.type */
		return static::getList( $base, $locale )->get( Application_Service_Web_UI::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_Web_InfoBox)|null
	 */
	public static function InfoBox( ?MVC_Base_Interface $base = null, ?Locale $locale = null ): null|Application_Module|Application_Service_Web_InfoBox
	{
		/** @phpstan-ignore return.type */
		return static::getList( $base, $locale )->get( Application_Service_Web_InfoBox::class );
	}
	
}