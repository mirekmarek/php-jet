<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Files\General;

use Jet\Application_Module;
use JetApplication\Application_Service_General_FileManager;
use JetApplication\Application_Service_General_FileManager_File;

use JetApplicationModule\Content\Files\Entity\Directory_File;

class Main extends Application_Module implements Application_Service_General_FileManager
{
	
	public function getFile( string $file_id ): ?Application_Service_General_FileManager_File
	{
		return Directory_File::get( $file_id );
	}
	
}