<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\InfoBoxes\Web;

use Jet\Application_Module;
use JetApplication\Application_Service_Web_InfoBox;
use JetApplicationModule\Content\InfoBoxes\Entity\InfoBox_Localized;

class Main extends Application_Module implements Application_Service_Web_InfoBox
{
	
	public function redner( string $internal_code ): string
	{
		$infobox = InfoBox_Localized::getActiveByCode( $internal_code );
		
		return $infobox?->getContent( process_content: true )??'';
	}
}