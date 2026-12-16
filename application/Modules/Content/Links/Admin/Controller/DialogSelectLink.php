<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Links\Admin;

use Jet\Http_Request;
use Jet\Locale;
use Jet\MVC;
use Jet\MVC_Controller_Default;
use Jet\Tr;
use Jet\UI;
use JetApplication\Application_Service_General;
use JetApplication\Application_Web;

class Controller_DialogSelectLink extends MVC_Controller_Default
{
	public function default_Action() : void
	{
		$GET = Http_Request::GET();
		
		
		$locale = $GET->getString('locale',
			default_value: Main::getDefaultLocale(),
			valid_values: array_keys(Main::getLocales())
		);
		$current_link = $GET->getString('current_link');
		
		$mode = 'internal';
		$URL = '';
		$selected_page = null;
		
		if($current_link) {
			$selected_page = Application_Service_General::LinksManager()->getPage( $current_link );
			if(!$selected_page) {
				$mode = 'external';
				$URL = $current_link;
			}
		}
		
		$mode = $GET->getString('mode', default_value: $mode, valid_values: ['internal', 'external']);
		
		
		$tabs = UI::tabs(
			tabs:[
				'internal' => Tr::_('Internal links'),
				'external' => Tr::_('External URL')
			],
			tab_url_creator: function( $tab ) {
				return Http_Request::currentURI(set_GET_params: ['mode'=>$tab]);
			},
			selected_tab_id: $mode
		);
		$this->view->setVar('tabs', $tabs);

		if($mode=='external') {
			$this->view->setVar('URL', $URL);
			$this->output('dialog/select-link/external');
		} else {
			$locale = new Locale($locale);
			
			Application_Service_General::LinksManager()->setContextBaseId( Main::getBaseId() );
			Application_Service_General::LinksManager()->setContextLocale( $locale );
			
			$pages = Main::getPageTree( $locale );
			
			$page_id = $GET->getString('page');
			if($pages->getNodeExists($page_id)) {
				$selected_page = MVC::getPage( $page_id, $locale, Application_Web::getBaseId() );
			}
			
			$_locale_tabs = [];
			foreach(Main::getLocales() as $l) {
				//$_locale_tabs[$l->toString()] = UI::flag($l).' '.$l->getName();
				$_locale_tabs[$l->toString()] = UI::flag($l);
			}
			
			$locale_tabs = UI::tabs(
				tabs:$_locale_tabs,
				tab_url_creator: function( $tab ) {
					return Http_Request::currentURI(set_GET_params: ['locale'=>$tab]);
				},
				selected_tab_id: $locale->toString()
			);
			
			
			$tree = UI::tree( $pages );
			if($selected_page) {
				$tree->setSelectedId( $selected_page->getId() );
			}
			
			
			
			$this->view->setVar('page_tree', $tree);
			$this->view->setVar('locale_tabs', $locale_tabs);
			$this->view->setVar('selected_page', $selected_page);
			$this->output('dialog/select-link/internal');
		}

		
	}
}