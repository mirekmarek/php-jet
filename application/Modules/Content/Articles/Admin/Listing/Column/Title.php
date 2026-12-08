<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Content\Articles\Admin;

use Jet\UI;
use JetApplication\Admin_CRUD_Listing_Column_StandardLink;
use JetApplicationModule\Content\Articles\Entity\Article;

class Listing_Column_Title extends Admin_CRUD_Listing_Column_StandardLink
{
	public const KEY = 'title';
	protected string $title = 'Title';
	
	
	protected function getText( mixed $item ): string
	{
		/** @var Article $item  */
		$res = '';
		
		foreach( $item::getLocales() as $locale ) {
			$res .= UI::flag( $locale ).' <a href="'.$this->getURL( $item ).'">'.$item->getLocalized( $locale )->getTitle().'</a>';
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
			$header[] = 'title '.$locale;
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
			$dat[] = $item->getLocalized( $locale )->getTitle();
		}
		return $dat;
		
	}
	
}