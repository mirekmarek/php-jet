<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

use Throwable;

/**
 *
 */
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

	public function requireModuleJavascript( string $js_file_name ) : void
	{
		if(str_contains($js_file_name, '..')) {
			return;
		}
		
		$original_file_path = $this->module_manifest->getModuleDir().'js/'.$js_file_name;
		
		$public_file_name = 'modules/'.md5($this->module_manifest->getName().'/'.$js_file_name.''.filemtime($original_file_path)).'.js';
		
		$public_file_path = SysConf_Path::getJs().$public_file_name;
		if(!IO_File::exists($public_file_path)) {
			IO_File::write(
				$public_file_path,
				IO_File::read($original_file_path)
			);
		}
		
		
		$URI = SysConf_URI::getJs().$public_file_name;
		
		MVC_Layout::getCurrentLayout()->requireJavascriptFile( $URI );
	}
	
	public function requireModuleCSS( string $css_file_name ) : void
	{
		if(str_contains($css_file_name, '..')) {
			return;
		}
		
		$original_file_path = $this->module_manifest->getModuleDir().'css/'.$css_file_name;
		
		$public_file_name = 'modules/'.md5($this->module_manifest->getName().'/'.$css_file_name.''.filemtime($original_file_path)).'.css';
		
		$public_file_path = SysConf_Path::getCss().$public_file_name;
		if(!IO_File::exists($public_file_path)) {
			IO_File::write(
				$public_file_path,
				IO_File::read($original_file_path)
			);
		}
		
		
		$URI = SysConf_URI::getCss().$public_file_name;
		
		MVC_Layout::getCurrentLayout()->requireCssFile( $URI );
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
	
	
}