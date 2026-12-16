<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Links\General;


use Jet\Application_Module;
use Jet\Locale;
use Jet\MVC;
use Jet\MVC_Page_Interface;
use JetApplication\Application_Service_General_LinksManager;

class Main extends Application_Module implements Application_Service_General_LinksManager
{
	protected ?string $context_base_id = null;
	protected ?Locale $context_locale = null;
	
	public function setContextBaseId( ?string $context_base_id ): void
	{
		$this->context_base_id = $context_base_id;
	}
	
	public function setContextLocale( ?Locale $context_locale ): void
	{
		$this->context_locale = $context_locale;
	}
	
	
	
	public function getContextBaseId(): ?string
	{
		return $this->context_base_id ? : MVC::getBase()->getId();
	}
	
	public function getContextLocale(): ?Locale
	{
		return $this->context_locale ? : Locale::getCurrentLocale();
	}
	
	
	
	
	public function getLink( MVC_Page_Interface $page ) : string
	{
		return "%LINK:{$page->getId()}:{$page->getLocale()}:{$page->getBaseId()}%";
	}
	
	public function getPage( string $link ): MVC_Page_Interface|false
	{
		if(
			!str_starts_with($link, '%LINK:') ||
			!str_ends_with($link, '%')
		) {
			return false;
		}
		
		$link = substr($link, 6);
		$link = substr($link, 0, -1);
		
		$link = explode(':', $link);
		
		$page_id = $link[0];
		if(!$page_id) {
			return false;
		}
		
		$base_id = $link[2]??$this->getContextBaseId();
		
		
		$locale = $link[1]??null;
		$locale = $locale ? new Locale($locale) : $this->getContextLocale();
		
		$base = MVC::getBase($base_id);
		if(!$base) {
			return false;
		}
		
		if(!$base->getHasLocale( $locale )) {
			$locale = $this->getContextLocale();
		}
		
		if(!$base->getHasLocale( $locale )) {
			$locale = $base->getDefaultLocale();
		}
		
		$page = MVC::getPage( $page_id, $locale, $base_id );
		
		if(!$page) {
			return false;
		}
		
		return $page;
	}
	
	
	/**
	 * @param string $text
	 * @return array<string>
	 */
	public function findLinks( string $text ) : array
	{
		if( !str_contains( $text, '%LINK:' ) ) {
			return [];
		}
		
		if( preg_match_all( '/%LINK:[^%\s]+%/', $text, $matches ) ) {
			return array_unique( $matches[0] );
		}
		
		return [];
	}
	
	public function processLinks( string &$text ) : void
	{
		$links = $this->findLinks( $text );
		$replace = [];
		foreach($links as $link) {
			$page = $this->getPage( $link );
			if(!$page) {
				$URL = '#broken-link#';
			} else {
				$URL = $page->getURL();
			}
			
			$replace[$link] = $URL;
		}
		
		if($replace) {
			$text = str_replace( array_keys($replace), array_values($replace), $text );
		}
	}
}