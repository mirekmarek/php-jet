<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\BaseObject_Interface_Serializable_JSON;

interface Application_Service_General_FileManager_File extends BaseObject_Interface_Serializable_JSON
{
	
	public function getId(): string;
	public function getIndex(): int;
	public function getURI(): string;
	public function getFilePath(): string;
	public function getFileName(): string;
	public function getFileMimeType(): string;
	public function getFileSize(): int;
	
}