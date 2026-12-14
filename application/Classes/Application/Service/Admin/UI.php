<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Application_Service_MetaInfo;
use Jet\Form;
use Jet\Locale;
use Jet\MVC_View;
use Closure;

#[Application_Service_MetaInfo(
	group: Application_Service_Admin::GROUP,
	is_mandatory: true,
	name:  'Admin UI module',
	description: ''
)]
interface Application_Service_Admin_UI
{
	public function initUI() : void;
	
	public function handleLocaleSwitch(): void;
	
	public function renderMainElements() : string;
	
	public function renderMainNavigation() : string;
	
	public function renderMainMenu() : string;
	
	public function renderSelectLocale() : string;
	
	public function renderBreadcrumbNavigation() : string;
	
	public function renderMessages() : string;
	
	public function renderDeleteConfirmation(
		Entity_Interface $item,
		?Application_Service_Admin_DataListingUI $listing_ui=null
	) : string;
	
	public function renderEditToolber( MVC_View $view ) : string;
	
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
	) : string;
	
	public function renderLocalizedPreviewIcon( Entity_IsLocalized_Interface $item ) : string;
	
}