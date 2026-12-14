<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

class Factory_Application
{

	protected static string $module_manifest_class_name = Application_Module_Manifest::class;
	protected static string $default_handler_class_name = Application_Modules_Handler_Default::class;
	protected static string $static_file_handler_class_name = Application_Module_StaticFilesHandler_Default::class;

	public static function getModuleManifestClassName(): string
	{
		return static::$module_manifest_class_name;
	}


	public static function setModuleManifestClassName( string $class_name ): void
	{
		static::$module_manifest_class_name = $class_name;
	}
	
	public static function getModuleManifestInstance(): Application_Module_Manifest
	{
		$class_name = static::getModuleManifestClassName();
		
		/** @phpstan-ignore return.type */
		return new $class_name();
	}

	public static function getDefaultModuleHandlerClassName(): string
	{
		return self::$default_handler_class_name;
	}
	
	public static function setDefaultModuleHandlerClassName( string $class_name ): void
	{
		self::$default_handler_class_name = $class_name;
	}

	public static function getDefaultModuleHandlerInstance(): Application_Modules_Handler
	{
		$class_name = static::getDefaultModuleHandlerClassName();
		
		/** @phpstan-ignore return.type */
		return new $class_name();
	}
	
	public static function getStaticFileHandlerClassName(): string
	{
		return self::$static_file_handler_class_name;
	}
	
	public static function setStaticFileHandlerClassName( string $class_name ): void
	{
		self::$static_file_handler_class_name = $class_name;
	}
	
	
	public static function getStaticFileHandlerInstance( Application_Module_Manifest $module_manifest ): Application_Module_StaticFilesHandler_Interface
	{
		$class_name = static::getStaticFileHandlerClassName();
		
		/** @var Application_Module_StaticFilesHandler_Interface $handler */
		$handler = new $class_name( $module_manifest );
		
		return $handler;
	}
	

}