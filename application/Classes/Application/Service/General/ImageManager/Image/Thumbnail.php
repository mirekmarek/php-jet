<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\BaseObject_Interface_Serializable_JSON;
use Jet\Data_Image;

interface Application_Service_General_ImageManager_Image_Thumbnail extends BaseObject_Interface_Serializable_JSON
{
	public function getURI() : string;
	public function getPath() : string;
	public function getMaximalSizeW() : int;
	public function getMaximalSizeH() : int;
	public function __toString() : string;
	public function getRealImage() : Data_Image;
	public function getWidth() : int;
	public function getHeight() : int;
	public function getMimeType() : string;
}
