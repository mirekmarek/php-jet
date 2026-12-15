<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Application_Service_MetaInfo;

#[Application_Service_MetaInfo(
	group: Application_Service_General::GROUP,
	is_mandatory: false,
	name:  'File manager',
	description: ''
)]
interface Application_Service_General_FileManager
{
	public function getFile( string $file_id ) : ?Application_Service_General_FileManager_File;
}