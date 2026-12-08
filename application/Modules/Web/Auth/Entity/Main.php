<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Web\Auth\Entity;

use Jet\Application_Module;
use Jet\EMail_Template_Provider;

class Main extends Application_Module implements EMail_Template_Provider
{
	
	public function getEMailTemplates(): array
	{
		return [
			new EMailTemplate_Welcome()
		];
	}
}