<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

use ReflectionClass;
use ReflectionMethod;
use Throwable;

abstract class Application_Module extends BaseObject
{
	public const MAIN_CLASS_NAME = 'Main';

	/**
	 *
	 * @var Application_Module_Manifest
	 */
	protected Application_Module_Manifest $module_manifest;


	/**
	 * @param Application_Module_Manifest $manifest
	 */
	public function __construct( Application_Module_Manifest $manifest )
	{
		$this->module_manifest = $manifest;
	}

	/**
	 * @return Application_Module_Manifest
	 */
	public function getModuleManifest(): Application_Module_Manifest
	{
		return $this->module_manifest;
	}
	
	
	/**
	 * @throws Application_Modules_Exception
	 */
	public function install(): void
	{
		try {
			$install_script = $this->module_manifest->getModuleInstallDirPath() . SysConf_Jet_Modules::getInstallScript();
			
			if( file_exists( $install_script ) ) {
				$module_instance = $this;
				
				require_once $install_script;
			}
			
			Translator::installApplicationModuleDictionaries( $this->module_manifest );

		} catch( Throwable $e ) {
			throw new Application_Modules_Exception(
				'Error while processing installation script: ' . get_class( $e ) . '::' . $e->getMessage(),
				Application_Modules_Exception::CODE_FAILED_TO_INSTALL_MODULE
			);
		}

	}


	/**
	 * @throws Application_Modules_Exception
	 */
	public function uninstall(): void
	{
		
		try {
			$uninstall_script = $this->module_manifest->getModuleInstallDirPath() . SysConf_Jet_Modules::getUninstallScript();
			
			if( file_exists( $uninstall_script ) ) {
				$module_instance = $this;
				
				require_once $uninstall_script;
			}
			
			Translator::uninstallApplicationModuleDictionaries( $this->module_manifest );

		} catch( Throwable $e ) {
			throw new Application_Modules_Exception(
				'Error while processing uninstall script: ' . get_class( $e ) . '::' . $e->getMessage(),
				Application_Modules_Exception::CODE_FAILED_TO_UNINSTALL_MODULE
			);
		}

	}


	/**
	 * Returns module views directory
	 *
	 * @return string
	 */
	public function getViewsDir(): string
	{
		return $this->module_manifest->getModuleDir() . SysConf_Jet_Modules::getViewsDir() . '/';
	}


	/**
	 * @param string $action
	 *
	 * @return bool
	 * @throws Application_Modules_Exception
	 *
	 */
	public function actionIsAllowed( string $action ): bool
	{
		$module_name = $this->module_manifest->getName();

		if( !$this->module_manifest->hasACLAction( $action ) ) {
			throw new Application_Modules_Exception(
				'Unknown ACL action \'' . $action . '\' (Module: ' . $module_name . ')',
				Application_Modules_Exception::CODE_UNKNOWN_ACL_ACTION
			);
		}

		return Auth::checkModuleActionAccess( $module_name, $action );
	}
	
	public function getStaticFilesHandler() : Application_Module_StaticFilesHandler_Interface
	{
		return Factory_Application::getStaticFileHandlerInstance( $this->module_manifest );
	}
	
	public function requireImage( string $image_file_name ) : string
	{
		return $this->getStaticFilesHandler()->requireImage( $image_file_name );
	}

	public function requireModuleJavascript( string $js_file_name ) : void
	{
		$this->getStaticFilesHandler()->requireModuleJavascript( $js_file_name );
	}
	
	public function requireModuleCSS( string $css_file_name ) : void
	{
		$this->getStaticFilesHandler()->requireModuleCSS( $css_file_name );
	}
	
	public static function getModuleName() : string
	{
		$start = strlen(SysConf_Jet_Modules::getModuleRootNamespace())+1;
		$end = (strlen('Main')+1)*-1;
		
		$module_name = substr( get_called_class(), $start, $end );
		$module_name = str_replace('\\', '.', $module_name);
		
		return $module_name;
	}
	
	public function actionAllowed( string $action ): bool
	{
		return Application_Modules::moduleInstance(static::getModuleName())->actionIsAllowed( $action );
	}
	
	
	/**
	 * @return array<string,string>
	 */
	public function getListOfControllers() : array
	{
		$controllers_dir_path = $this->module_manifest->getModuleDir() . 'Controller/';
		
		$files = IO_Dir::getFilesList( $controllers_dir_path, '*.php' );
		
		$base_class_name = substr(static::class, 0, -4);
		$base_class_name = $base_class_name . 'Controller_';
		
		$controllers = [];
		foreach( $files as $path=>$name ) {
			$name = substr($name, 0, -4);
			
			$controller_class_name = $base_class_name . $name;
			
			/** @phpstan-ignore argument.type */
			$_class = new ReflectionClass( $controller_class_name );
			
			$parents = [];
			
			while( ($parent = $_class->getParentClass()) ) {
				$parents[] = $parent->getName();
				$_class = $parent;
			}
			
			if( !in_array( MVC_Controller::class, $parents ) ) {
				continue;
			}
			
			
			$controllers[$name] = $name;
		}
		
		
		return $controllers;
		
	}
	
	/**
	 * @return array<string,string>
	 */
	public function getListOfControllerActions( string $controller_name ) : array
	{
		$class_name = $this->module_manifest->getNamespace() . 'Controller_' . $controller_name;
		
		/** @phpstan-ignore argument.type */
		$reflection = new ReflectionClass( $class_name );
		
		$methods = $reflection->getMethods( ReflectionMethod::IS_PUBLIC );
		
		$actions = [];
		
		foreach( $methods as $method ) {
			$name = $method->getName();
			if( !str_ends_with( $name, '_Action' ) ) {
				continue;
			}
			
			$name = substr( $name, 0, -7 );
			
			$actions[$name] = $name;
		}
		
		return $actions;
		
	}
	
}