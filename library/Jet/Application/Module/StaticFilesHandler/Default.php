<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

use RuntimeException;

class Application_Module_StaticFilesHandler_Default implements Application_Module_StaticFilesHandler_Interface
{
	protected Application_Module_Manifest $module_manifest;
	
	public function __construct( Application_Module_Manifest $module_manifest ) {
		$this->module_manifest = $module_manifest;
	}
	
	public function requireImage( string $image_file_name ) : string
	{
		if(str_contains($image_file_name, '..')) {
			return '';
		}
		
		$ext = pathinfo($image_file_name, PATHINFO_EXTENSION);
		
		$module_image_path = $this->module_manifest->getModuleDir().'images/'.$image_file_name;
		if(!IO_File::isReadable($module_image_path)) {
			throw new RuntimeException('Image '.$image_file_name.' does not exists');
		}
		
		$public_file_name = 'images/m/'.md5($this->module_manifest->getName().'/'.$image_file_name.''.filemtime($module_image_path)).'.'.$ext;
		
		$public_file_path = SysConf_Path::getImages().$public_file_name;
		
		$target_dir = pathinfo($public_file_path, PATHINFO_DIRNAME);
		if(!IO_Dir::exists($target_dir)) {
			IO_Dir::create($target_dir);
		}
		
		IO_File::copy($module_image_path, $public_file_path);
		
		
		return SysConf_URI::getImages().$public_file_name;
		
	}
	
	public function requireModuleJavascript( string $js_file_name ) : void
	{
		if(str_contains($js_file_name, '..')) {
			return;
		}
		
		$original_file_path = $this->module_manifest->getModuleDir().'js/'.$js_file_name;
		if(!IO_File::isReadable($original_file_path)) {
			throw new RuntimeException('Javascript '.$js_file_name.' does not exists');
		}
		
		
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
		if(!IO_File::isReadable($original_file_path)) {
			throw new RuntimeException('CSS '.$css_file_name.' does not exists');
		}
		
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
	
}