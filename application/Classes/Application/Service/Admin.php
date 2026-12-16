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
use Jet\SysConf_Path;

class Application_Service_Admin
{
	public const GROUP = 'Admin';
	
	protected static ?Application_Service_List $list = null;
	
	public static function getList(): Application_Service_List
	{
		if(!static::$list) {
			static::$list = new Application_Service_List(
				SysConf_Path::getConfig().'services/admin.php',
				static::GROUP
			);
		}
		
		return static::$list;
	}
	
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_Admin_ImageManager)|null
	 */
	public static function ImageManager() : null|Application_Module|Application_Service_Admin_ImageManager
	{
		/** @phpstan-ignore return.type */
		return static::getList()->get( Application_Service_Admin_ImageManager::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_Admin_FileManager)|null
	 */
	public static function FileManager() : null|Application_Module|Application_Service_Admin_FileManager
	{
		/** @phpstan-ignore return.type */
		return static::getList()->get( Application_Service_Admin_FileManager::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_Admin_LinksManager)|null
	 */
	public static function LinksManager() : null|Application_Module|Application_Service_Admin_LinksManager
	{
		/** @phpstan-ignore return.type */
		return static::getList()->get( Application_Service_Admin_LinksManager::class );
	}
	
	/**
	 * @phpstan-return Application_Module&Application_Service_Admin_Auth_Controller
	 */
	public static function AuthController() : Application_Module|Application_Service_Admin_Auth_Controller
	{
		/** @phpstan-ignore return.type */
		return static::getList()->get( Application_Service_Admin_Auth_Controller::class );
	}
	
	/**
	 * @phpstan-return Application_Module&Application_Service_Admin_Auth_LoginModule
	 */
	public static function AuthLoginModule() : Application_Module|Application_Service_Admin_Auth_LoginModule
	{
		/** @phpstan-ignore return.type */
		return static::getList()->get( Application_Service_Admin_Auth_LoginModule::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_Admin_Logger)|null
	 */
	public static function Logger() : null|Application_Module|Application_Service_Admin_Logger
	{
		/** @phpstan-ignore return.type */
		return static::getList()->get( Application_Service_Admin_Logger::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_Admin_Translator)|null
	 */
	public static function Translator() : null|Application_Module|Application_Service_Admin_Translator
	{
		/** @phpstan-ignore return.type */
		return static::getList()->get( Application_Service_Admin_Translator::class );
	}
	
	/**
	 * @phpstan-return Application_Module&Application_Service_Admin_UI
	 */
	public static function UI() : Application_Module|Application_Service_Admin_UI
	{
		/** @phpstan-ignore return.type */
		return static::getList()->get( Application_Service_Admin_UI::class );
	}
	
	
	/**
	 * @phpstan-return Application_Module&Application_Service_Admin_DataListingUI
	 */
	public static function DataListingUI() : Application_Service_Admin_DataListingUI
	{
		/** @noinspection PhpIncompatibleReturnTypeInspection */
		/** @phpstan-ignore return.type */
		return static::getList()->get( Application_Service_Admin_DataListingUI::class );
	}

}