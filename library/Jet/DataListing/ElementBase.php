<?php
/**
 *
 * @copyright Copyright (c) 2011-2022 Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

abstract class DataListing_ElementBase extends BaseObject
{
	public const KEY = null;
	
	protected DataListing $listing;
	
	protected ?Application_Module $context_module = null;
	
	public function getKey(): string
	{
		return static::KEY;
	}
	
	public function setListing( DataListing $listing ): void
	{
		$this->listing = $listing;
	}
	
	public function getListing(): DataListing
	{
		return $this->listing;
	}
	
	public function getContextModule(): ?Application_Module
	{
		if($this->context_module) {
			return $this->context_module;
		}
		
		return $this->listing->getContextModule();
	}
	
	public function setContextModule( ?Application_Module $context_module ): void
	{
		$this->context_module = $context_module;
	}

}