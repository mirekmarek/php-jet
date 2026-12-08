<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Application_Module;
use Jet\Application_Service_MetaInfo;
use Jet\DataListing;
use Jet\DataListing_Filter;
use Jet\DataListing_Operation;
use Jet\UI_button;

#[Application_Service_MetaInfo(
	group: Application_Service_Admin::GROUP,
	is_mandatory: true,
	name:  'Data Listing UI',
	description: ''
)]
abstract class Application_Service_Admin_DataListingUI extends Application_Module
{
	protected DataListing $listing;
	protected Application_Module $context_module;
	
	protected ?UI_button $create_button = null;
	
	public function init( DataListing $listing, Application_Module $context_module ) : void
	{
		$this->listing = $listing;
		$this->context_module = $context_module;
		$listing->setContextModule( $context_module );
	}
	
	public function getListing(): DataListing
	{
		return $this->listing;
	}
	
	public function getContextModule(): Application_Module
	{
		return $this->context_module;
	}
	
	
	
	public function getCreateButton(): ?UI_button
	{
		return $this->create_button;
	}
	
	public function setCreateButton( ?UI_button $create_button ): void
	{
		$this->create_button = $create_button;
	}
	
	abstract public function render() : string;
	
	abstract public function renderListingFilter(
		DataListing_Filter $filter,
		?string $title=null,
		?callable $renderer = null
	) : string;
	
	abstract public function renderListingOperationForm( DataListing_Operation $operation, UI_button $confimation_button ) : string;
	
	abstract public function renderItemDetailButtons( string|int $current_item_id ) : string;
}