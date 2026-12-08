<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


/**
 *
 */
abstract class DataListing_Column extends DataListing_ElementBase_WithView
{
	protected string $view_relative_dir = 'list/column/';
	protected string $title = '';
	
	protected bool $is_visible = true;
	
	protected int $index = 0;
	
	protected function getListingView() : ?MVC_View
	{
		return $this->listing->getColumnView();
	}
	
	protected function getView() : MVC_View
	{
		parent::getView();
		$this->view->setVar('column', $this );
		
		return $this->view;
	}

	
	public function getTitle(): string
	{
		return Tr::_($this->title);
	}
	
	
	
	public function getIcon() : string
	{
		return '';
	}
	
	public function isMandatory() : bool
	{
		return false;
	}
	
	public function getDisallowSort(): bool
	{
		return false;
	}
	
	public function getIsVisible(): bool
	{
		if($this->isMandatory()) {
			return true;
		}
		
		return $this->is_visible;
	}
	
	public function setIsVisible( bool $is_visible ): void
	{
		$this->is_visible = $is_visible;
	}
	
	public function getIndex(): int
	{
		return $this->index;
	}
	
	public function setIndex( int $index ): void
	{
		$this->index = $index;
	}
	
	
	/**
	 * @return array<string>|string
	 */
	public function getOrderByAsc(): array|string
	{
		return '+'.$this->getKey();
	}
	
	/**
	 * @return array<string>|string
	 */
	public function getOrderByDesc(): array|string
	{
		return '-'.$this->getKey();
	}
	
	
	public function render( mixed $item ) : string
	{
		$view = $this->getView();
		$view->setVar('item', $item);
		
		return $view->render( $this->getKey() );
	}
	
	public function initializer( UI_dataGrid_column $column ) : void
	{
	}
	
	/**
	 * @return string|array<string>|null
	 */
	public function getExportHeader() : null|string|array
	{
		return null;
	}
	
	/**
	 * @param mixed $item
	 * @return float|int|bool|string|list<mixed>|object
	 */
	public function getExportData( mixed $item ) : float|int|bool|string|array|object
	{
		return '';
	}
	
}