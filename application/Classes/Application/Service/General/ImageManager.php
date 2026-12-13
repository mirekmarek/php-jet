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
	name:  'Image manager',
	description: ''
)]
interface Application_Service_General_ImageManager
{
	public function getImage( string $image_id ) : ?Application_Service_General_ImageManager_Image;
	public function getThumbnail( string $image_id, int $max_w, int $max_h ) : ?Application_Service_General_ImageManager_Image_Thumbnail;
}