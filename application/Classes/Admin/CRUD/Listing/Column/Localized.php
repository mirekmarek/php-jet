<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataListing_Column;
use Jet\UI;

abstract class Admin_CRUD_Listing_Column_Localized extends DataListing_Column
{
	abstract protected function getText( Entity_IsLocalized_Item_Interface $item ) : string;
	protected function getExportText( Entity_IsLocalized_Item_Interface $item ) : string
	{
		return $this->getText( $item );
	}
	
	protected function getURL( mixed $item ) : string|false
	{
		return '';
	}
	
	public function render( mixed $item ) : string
	{
		/**
		 * @var Entity_IsLocalized_Interface $item
		 */
		$url = $this->getURL( $item );
		
		$res = '<div style="justify-content:left;display: grid;grid-template-columns: auto auto;gap:10px;">';
		
		foreach($item::getLocales() as $locale) {
			$localized = $item->getLocalized( $locale );
			
			$res .= UI::flag( $locale );
			
			if($url) {
				$res .= '<div><a href="'.$url.'">'.nl2br($this->getText($localized)).'</a></div>';
			} else {
				$res .= '<div>'.nl2br($this->getText($localized)).'</div>';
			}
		}
		
		$res .= '</div>';
		
		return $res;
		//return nl2br($this->getText( $item ));
		
	}
	
	/**
	 * @param mixed $item
	 * @return float|int|bool|string|list<mixed>|object
	 * @phpstan-return array<string,string>
	 */
	public function getExportData( mixed $item ) : float|int|bool|string|array|object
	{
		/** @var Entity_IsLocalized_Interface $item  */
		
		$dat = [];
		foreach($item::getLocales() as $locale) {
			$dat[$locale->toString()] = $this->getExportText($item->getLocalized( $locale ));
		}
		return $dat;
		
	}
	
	/**
	 * @return string|array<string>|null
	 * @phpstan-return list<string>
	 */
	public function getExportHeader() : null|string|array
	{
		/** @var Admin_CRUD_Listing $listing */
		$listing = $this->listing;
		
		/** @var Entity_IsLocalized_Interface $class */
		$class = $listing::getEntityClass();
		
		$header = [];
		foreach($class::getLocales() as $locale) {
			$header[] = $this->getTitle().' '.$locale;
		}
		return $header;
	}
	
	
	public function getDisallowSort() : bool
	{
		return true;
	}
	
}