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


class Application_Service_General {
	
	public const GROUP = 'general';
	
	protected static ?Application_Service_List $list = null;
	
	public static function list(): Application_Service_List
	{
		if(!static::$list) {
			static::$list = new Application_Service_List(
				SysConf_Path::getConfig().'services/general.php',
				static::GROUP
			);
		}
		
		return static::$list;
	}
	
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_General_ExportsManager)|null
	 */
	public static function Exports() : Application_Service_General_ExportsManager|Application_Module|null
	{
		/** @phpstan-ignore return.type */
		return static::list()->get( Application_Service_General_ExportsManager::class );
	}
	
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_General_SysServices)|null
	 */
	public static function SysServices() : Application_Service_General_SysServices|Application_Module|null
	{
		/** @phpstan-ignore return.type */
		return static::list()->get( Application_Service_General_SysServices::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_General_OAuth_Manager)|null
	 */
	public static function OAuthManager() : Application_Service_General_OAuth_Manager|Application_Module|null
	{
		/** @phpstan-ignore return.type */
		return static::list()->get( Application_Service_General_OAuth_Manager::class );
	}
	
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_General_EMailTemplate)|null
	 */
	public static function EMailTemplateService() : Application_Service_General_EMailTemplate|Application_Module|null
	{
		/** @phpstan-ignore return.type */
		return static::list()->get( Application_Service_General_EMailTemplate::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_General_ImageManager)|null
	 */
	public static function ImageManager(): null|Application_Module|Application_Service_General_ImageManager
	{
		/** @phpstan-ignore return.type */
		return static::list()->get( Application_Service_General_ImageManager::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_General_FileManager)|null
	 */
	public static function FileManager(): null|Application_Module|Application_Service_General_FileManager
	{
		/** @phpstan-ignore return.type */
		return static::list()->get( Application_Service_General_FileManager::class );
	}
	
	/**
	 * @phpstan-return (Application_Module&Application_Service_General_LinksManager)|null
	 */
	public static function LinksManager(): null|Application_Module|Application_Service_General_LinksManager
	{
		/** @phpstan-ignore return.type */
		return static::list()->get( Application_Service_General_LinksManager::class );
	}
	
}