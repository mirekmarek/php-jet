<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\UI;

use Closure;
use Jet\Application_Module;
use Jet\Factory_MVC;
use Jet\Form;
use Jet\Locale;
use Jet\MVC_View;
use Jet\Tr;
use JetApplication\Admin_CRUD_Entity_Interface;
use JetApplication\Application_Service_Admin_DataListingUI;
use JetApplication\Application_Service_Admin_UI;


class Main extends Application_Module implements Application_Service_Admin_UI
{
	public function renderMainElements() : string
	{
		
		return Tr::setCurrentDictionaryTemporary(
			dictionary: $this->module_manifest->getName(),
			action: function() {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				return $view->render('main-elements');
			}
		);
		
		
	}
	
	public function renderDeleteConfirmation(
		Admin_CRUD_Entity_Interface $item,
		?Application_Service_Admin_DataListingUI $listing_ui = null
	) : string
	{
		$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		$view->setVar('item', $item);
		$view->setVar('listing_ui', $listing_ui);
		
		return $view->render('delete-confirmation');
	}
	
	public function renderEditToolber( MVC_View $view ) : string
	{
		$_view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		$_view->setVar('item', $view->getRaw('item') );
		$_view->setVar('form', $view->getRaw('form') );
		$_view->setVar('listing_ui', $view->getRaw('listing_ui') );
		
		
		return $_view->render('edit-toolbar');
	}
	
	/**
	 * @param array<Locale> $locales
	 * @param Form $form
	 * @param Closure $localized_data_renderer
	 * @param Locale|null $selected_locale
	 * @return string
	 */
	public function renderLocalized(
		array $locales,
		Form $form,
		Closure $localized_data_renderer,
		?Locale $selected_locale=null
	) : string
	{
		if($selected_locale===null) {
			$selected_locale = $_COOKIE['selected_locale']??null;
			if($selected_locale) {
				$selected_locale = new Locale($selected_locale);
			}
		}
		
		$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		$view->setVar('locales', $locales);
		$view->setVar('form', $form);
		$view->setVar('localized_data_renderer', $localized_data_renderer);
		$view->setVar('selected_locale', $selected_locale);
		
		return $view->render('localized');
	}
}