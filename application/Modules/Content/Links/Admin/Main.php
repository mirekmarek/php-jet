<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Links\Admin;

use Jet\Application_Module;
use Jet\Data_Tree;
use Jet\Factory_MVC;
use Jet\Locale;
use Jet\MVC;
use Jet\MVC_Page_Interface;
use Jet\Translator;
use JetApplication\Application_Service_Admin_LinksManager;
use JetApplication\Application_Web;


class Main extends Application_Module implements Application_Service_Admin_LinksManager
{
	
	/**
	 * @return array<string,Locale>
	 */
	public static function getLocales() : array
	{
		$locales = [];
		
		foreach(Application_Web::getBase()->getLocales() as $locale) {
			/** @var Locale $locale */
			$locales[$locale->toString()] = $locale;
		}
		
		return $locales;
	}
	
	public static function getDefaultLocale() : Locale
	{
		return Application_Web::getBase()->getDefaultLocale();
	}
	
	public function includeSelectLinkDialog(): string
	{
		return Translator::setCurrentDictionaryTemporary(
			$this->module_manifest->getName(),
			function() {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				return $view->render('dialog/select-link/hook');
			}
		);
		
	}
	
	public static function getBaseId() : string
	{
		return Application_Web::getBaseId();
	}
	
	public static function getPageTree( Locale $locale ) : Data_Tree
	{
		$_pages = MVC::getPages(
			base_id: static::getBaseId(),
			locale: new Locale($locale)
		);
		
		$pages = [];
		foreach($_pages as $p) {
			if($p->getId()==MVC::HOMEPAGE_ID) {
				continue;
			}
			
			$pages[] = new class( $p )
			{
				protected MVC_Page_Interface $page;
				
				public function __construct( MVC_Page_Interface $page )
				{
					$this->page = $page;
				}
				
				public function getId() : string
				{
					return $this->page->getId();
				}
				
				public function getParentId() : string
				{
					return $this->page->getParent()?->getId()??MVC::HOMEPAGE_ID;
				}
				
				
				public function getName() : string
				{
					return $this->page->getName();
				}
			};
		}
		
		$pages_tree = new Data_Tree();
		$pages_tree->getRootNode()->setId( MVC::HOMEPAGE_ID );
		$pages_tree->getRootNode()->setLabel('Homepage');
		$pages_tree->setAdoptOrphans( true );
		$pages_tree->setDataSource( $pages );

		return $pages_tree;
	}

}
