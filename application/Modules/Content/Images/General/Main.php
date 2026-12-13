<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Images\General;

use Jet\Application_Module;
use JetApplication\Application_Service_General_ImageManager;
use JetApplication\Application_Service_General_ImageManager_Image;
use JetApplication\Application_Service_General_ImageManager_Image_Thumbnail;
use JetApplicationModule\Content\Images\Entity\Gallery_Image;
use Throwable;

class Main extends Application_Module implements Application_Service_General_ImageManager
{
	
	public function getImage( string $image_id ): ?Application_Service_General_ImageManager_Image
	{
		return Gallery_Image::get( $image_id );
	}
	
	public function getThumbnail( string $image_id, int $max_w, int $max_h ): ?Application_Service_General_ImageManager_Image_Thumbnail
	{
		try {
			$thb = $this->getImage($image_id)?->getThumbnail($max_w, $max_h);
		} catch( Throwable $e ) {
			return null;
		}

		return $thb;
	}
}