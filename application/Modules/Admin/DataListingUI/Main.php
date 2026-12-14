<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\DataListingUI;

use Jet\Application_Module;
use Jet\DataListing;
use Jet\DataListing_Filter;
use Jet\DataListing_Operation;
use Jet\Factory_MVC;
use Jet\Navigation_Breadcrumb;
use Jet\Tr;
use Jet\UI_button;
use JetApplication\Application_Service_Admin_DataListingUI;

/**
 *
 */
class Main extends Application_Service_Admin_DataListingUI
{
	protected Schema_Manager $schema_manager;
	
	public function init( DataListing $listing, Application_Module $context_module ) : void
	{
		parent::init( $listing, $context_module );
		
		$this->schema_manager = new Schema_Manager( $this->listing );
		
		$edit_column = new Listing_Column_Edit();
		$edit_column->setContextModule( $this );
		
		$this->listing->addColumn( $edit_column, true );
	}
	
	public function render(): string
	{
		$this->requireModuleCSS('listing.css');
		$this->requireModuleCSS('grid-schema.css');
		
		$this->requireModuleJavascript('list.js');
		$this->requireModuleJavascript('filter.js');
		$this->requireModuleJavascript('grid-schema.js');
		$this->requireModuleJavascript('operations.js');
		
		$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		$view->setVar( 'ui_module', $this );
		$view->setVar( 'listing', $this->listing );
		$view->setVar( 'schema_manager', $this->schema_manager );
		
		$this->schema_manager->handle();
		
		
		return $view->render('listing');
	}

	
	public function renderListingFilter(
		DataListing_Filter $filter,
		?string $title=null,
		?callable $renderer = null
	) : string {
		$is_active = $filter->isActive();
		$form_fields = $filter->getFormFields();
		
		if($title===null) {
			foreach($form_fields as $form_field) {
				$title = $form_field->getLabel();
				break;
			}
		}
		
		$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		
		$view->setVar('filter', $filter);
		$view->setVar('title', $title);
		$view->setVar('form_fields', $form_fields);
		$view->setVar('is_active', $is_active);
		$view->setVar('renderer', $renderer);
		
		return $view->render('filter');
	}
	
	public function renderListingOperationForm( DataListing_Operation $operation, UI_button $confimation_button ) : string
	{
		$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
		
		$view->setVar('operation', $operation);
		$view->setVar('confimation_button', $confimation_button);
		
		return $view->render('operation-form');
	}
	
	public function renderItemDetailButtons( string|int $current_item_id ) : string
	{
		Navigation_Breadcrumb::getItems()[1]->setURL( $list_uri = $this->listing->getURI() );
		
		if(!$current_item_id) {
			return '';
		}
		
		return Tr::setCurrentDictionaryTemporary(
			dictionary: $this->module_manifest->getName(),
			action: function() use ($current_item_id) {
				$list_uri = $this->listing->getURI();
				
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				
				$view->setVar('list_uri', $list_uri);
				
				if(($prev_item_id = $this->listing->getPrevItemId( $current_item_id ))) {
					$view->setVar( 'prev_item_url', $this->listing->getItemOperator()->getEditURL( $prev_item_id ) );
				}
				if(($next_item_id = $this->listing->getNextItemId( $current_item_id ))) {
					$view->setVar( 'next_item_url', $this->listing->getItemOperator()->getEditURL( $next_item_id ) );
				}
				
				return $view->render('item-detail-buttons');
			}
		);
		
	}
	
}