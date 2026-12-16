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
use Jet\MVC;
use Jet\MVC_Page_Interface;

#[Application_Service_MetaInfo(
	group: Application_Service_General::GROUP,
	is_mandatory: false,
	name: 'Links manager',
	description: ''
)]
interface Application_Service_General_LinksManager
{
	public function setContextBaseId( ?string $context_base_id ): void;
	
	public function setContextLocale( ?Locale $context_locale ): void;
	
	
	public function getContextBaseId(): ?string;
	
	public function getContextLocale(): ?Locale;
	
	
	public function getPage( string $link ): MVC_Page_Interface|false;
	
	public function getLink( MVC_Page_Interface $page ) : string;
	
	/**
	 * @param string $text
	 * @return array<string>
	 */
	public function findLinks( string $text ) : array;
	
	public function processLinks( string &$text ) : void;
	
}