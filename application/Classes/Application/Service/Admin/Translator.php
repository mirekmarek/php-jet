<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Application_Service_MetaInfo;
use Jet\Locale;

#[Application_Service_MetaInfo(
	group: Application_Service_Admin::GROUP,
	is_mandatory: false,
	name:  'Admin Translator Service',
	description: ''
)]
interface Application_Service_Admin_Translator
{
	public function isReady() : bool;
	public function getServiceURL() : string;
	public function translateText( Locale $from, Locale $to, string $text ) : string;
}