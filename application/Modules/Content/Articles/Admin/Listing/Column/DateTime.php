<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Content\Articles\Admin;

use Jet\Locale;
use Jet\UI;
use JetApplication\Admin_CRUD_Listing_Column_SimpleText;
use JetApplicationModule\Content\Articles\Entity\Article;

class Listing_Column_DateTime extends Admin_CRUD_Listing_Column_SimpleText
{
	public const KEY = 'date_time';
	protected string $title = 'Date and time';
	
	protected function getText( mixed $item ): string
	{
		/** @var Article $item  */
		$res = '';
		
		foreach( $item::getLocales() as $locale ) {
			$res .= UI::flag( $locale ).' <a href="'.$this->getURL( $item ).'">'.Locale::dateAndTime($item->getLocalized( $locale )->getDateTime()).'</a>';
			$res .= '<br>';
		}
		
		return $res;
	}
	
	public function getDisallowSort() : bool
	{
		return true;
	}
	
	/**
	 * @return string|array<string>|null
	 */
	public function getExportHeader() : null|string|array
	{
		$header = [];
		foreach(Article::getLocales() as $locale) {
			$header[] = 'date '.$locale;
		}
		return $header;
	}
	
	/**
	 * @param mixed $item
	 * @return float|int|bool|string|list<mixed>|object
	 */
	public function getExportData( mixed $item ) : float|int|bool|string|array|object
	{
		/** @var Article $item  */
		
		$dat = [];
		foreach(Article::getLocales() as $locale) {
			$dat[] = $item->getLocalized( $locale )->getDateTime()?->format('Y-m-d H:i:s')??'';
		}
		return $dat;
		
	}
}