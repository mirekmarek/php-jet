<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

use JetApplication\Application_Service_General;

#[Application_Service_MetaInfo(
	group: Application_Service_General::GROUP,
	is_mandatory: false,
	name:  'e-mail template service',
	description: ''
)]
interface EMail_TemplateService {
	
	public function getTemplateText( EMail_Template $template, Locale $locale, string $specification='' ) : ?EMail_Template_Text_Interface;
	
	public function getLayout( string $layout_id ) : ?EMail_Template_Layout_Interface;
}