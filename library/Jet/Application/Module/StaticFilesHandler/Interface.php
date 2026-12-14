<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

interface Application_Module_StaticFilesHandler_Interface
{
	public function __construct( Application_Module_Manifest $module_manifest );
	
	public function requireImage( string $image_file_name ) : string;
	
	public function requireModuleJavascript( string $js_file_name ) : void;
	
	public function requireModuleCSS( string $css_file_name ) : void;
	
}