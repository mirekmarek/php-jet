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
abstract class DataListing extends BaseObject
{
	use DataListing_Traits_Params;
	use DataListing_Traits_Columns;
	use DataListing_Traits_Operations;
	use DataListing_Traits_Filters;
	use DataListing_Traits_Exports;
	use DataListing_Traits_GridCreator;
	use DataListing_Traits_Sort;
	use DataListing_Traits_Pagination;
	use DataListing_Traits_PrevNext;
	
	protected ?Application_Module $context_module = null;
	protected ?MVC_View $column_view = null;
	protected ?MVC_View $filter_view = null;
	protected ?MVC_View $operation_view = null;
	
	protected ?DataListing_ItemOperator $item_operator = null;

	
	/**
	 * @var array<string|int>|null
	 */
	protected ?array $all_ids = null;
	
	abstract protected function getItemList(): DataModel_Fetch_Instances;
	
	public function getContextModule(): ?Application_Module
	{
		return $this->context_module;
	}
	
	public function setContextModule( ?Application_Module $context_module ): void
	{
		$this->context_module = $context_module;
		foreach($this->getColumns() as $column) {
			if(!$column->getContextModule()) {
				$column->setContextModule( $context_module );
			}
		}
		
		foreach($this->getOperations() as $operation) {
			if(!$operation->getContextModule()) {
				$operation->setContextModule( $context_module );
			}
		}
		
		foreach($this->getFilters() as $filter) {
			if(!$filter->getContextModule()) {
				$filter->setContextModule( $context_module );
			}
		}
	}
	
	
	
	/**
	 * @return array<string|int>
	 */
	abstract protected function getIdList() : array;
	
	public function setFilterView( ?MVC_View $filter_view ): void
	{
		$this->filter_view = $filter_view;
	}
	
	public function getFilterView(): ?MVC_View
	{
		return $this->filter_view;
	}
	
	public function setColumnView( ?MVC_View $column_view ): void
	{
		$this->column_view = $column_view;
	}
	
	public function getColumnView(): ?MVC_View
	{
		return $this->column_view;
	}
	
	public function getOperationView(): ?MVC_View
	{
		return $this->operation_view;
	}
	
	public function setOperationView( ?MVC_View $operation_view ): void
	{
		$this->operation_view = $operation_view;
	}
	
	abstract public function itemGetter( int|string $id ) : mixed;
	
	public function handle(): void
	{
		$this->catchFilterParams();
		$this->catchPaginationParams();
		$this->catchSortParams();
		$this->catchFilterForm();
		$this->performExports();
		$this->performOperations();
	}
	
	
	public function getList(): DataModel_Fetch_Instances
	{
		$list = $this->getItemList();
		
		$list->getQuery()->setWhere( $this->getFilterWhere() );
		
		if( ($order_by = $this->getQueryOrderBy()) ) {
			$list->getQuery()->setOrderBy( $order_by );
		}
		
		return $list;
	}
	
	
	/**
	 * @return array<string|int>
	 */
	public function getAllIds(): array
	{
		if( $this->all_ids === null ) {
			$this->all_ids = $this->getIdList();
		}
		
		return $this->all_ids;
	}
	

	public function setColumnViewRelativeDir( string $relative_dir ) : void
	{
		foreach( $this->columns as $column ) {
			$column->setViewRelativeDir( $relative_dir );
		}
	}
	
	public function setFilterViewRelativeDir( string $relative_dir ) : void
	{
		foreach( $this->filters as $filter ) {
			$filter->setViewRelativeDir( $relative_dir );
		}
	}
	
	public function setOperationViewRelativeDir( string $relative_dir ) : void
	{
		foreach( $this->operations as $operation ) {
			$operation->setViewRelativeDir( $relative_dir );
		}
	}
	
	public function getItemOperator(): ?DataListing_ItemOperator
	{
		return $this->item_operator;
	}
	
	public function setItemOperator( ?DataListing_ItemOperator $item_operator ): void
	{
		$this->item_operator = $item_operator;
	}
	
	public function getItemEditURL( DataModel|int|string $item_or_id ): string|false
	{
		return $this->item_operator->getEditURL( $item_or_id );
	}
	
}