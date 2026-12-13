<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\BaseObject_Interface_Serializable_JSON;

interface Application_Service_General_ImageManager_Image extends BaseObject_Interface_Serializable_JSON
{
	
	public function getId(): string;
	public function getIndex(): int;
	public function getFilePath(): string;
	public function getURI(): string;
	public function getFileName(): string;
	public function getFileMimeType(): string;
	public function getFileSize(): int;
	public function getImageSizeH(): int;
	public function getImageSizeW(): int;
	public function getThumbnail( int $maximal_size_w, int $maximal_size_h ): Application_Service_General_ImageManager_Image_Thumbnail;
	
}