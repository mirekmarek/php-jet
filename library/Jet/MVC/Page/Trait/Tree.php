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
trait MVC_Page_Trait_Tree
{

	protected ?string $parent_id = null;
	protected ?MVC_Page_Interface $__parent = null;
	
	/**
	 * @var array<string>
	 */
	protected array $children = [];

	/**
	 * @var array<string,MVC_Page_Interface>|null
	 */
	protected array|null $__children = null;
	
	#[Form_Definition(
		type: Form_Field::TYPE_INT,
		label: 'Page order:'
	)]
	protected int $order = 0;

	public function setParentId( string $page_id ) : void
	{
		$this->parent_id = $page_id;
	}

	public function getParent(): static|null
	{
		if( !$this->parent_id ) {
			return null;
		}

		if( !$this->__parent ) {
			$this->__parent = static::_get( $this->parent_id, $this->getLocale(), $this->getBase()->getId() );
		}
		
		/** @phpstan-ignore return.type */
		return $this->__parent;
	}

	/**
	 * @return array<string>
	 */
	public function getPath(): array
	{
		$path = [$this->getId()];

		$parent = $this;
		while( ($parent = $parent->getParent()) ) {

			array_unshift( $path, $parent->getId() );
		}

		return $path;
	}

	/**
	 * @return array<string,MVC_Page_Interface>
	 */
	public function getChildren(): array
	{
		if( $this->__children === null ) {
			$this->__children = [];

			foreach( $this->children as $id ) {
				$ch = static::_get( $id, $this->getLocale(), $this->getBase()->getId() );

				if( $ch ) {
					$this->__children[$id] = $ch;
				}
			}

			uasort(
				$this->__children,
				function( MVC_Page $a, MVC_Page $b ) {
					return $a->getOrder() <=> $b->getOrder();
				}
			);

		}

		return $this->__children;
	}


	/**
	 * @return array<string>
	 */
	public function getChildrenKeys(): array
	{
		$result = [];

		foreach( $this->getChildren() as $page ) {
			$result[] = $page->getKey();
		}

		return $result;
	}

	/**
	 * @return array<string>
	 */
	public function getChildrenIds(): array
	{
		return $this->children;
	}

	public function getOrder(): int
	{
		return $this->order;
	}

	public function setOrder( int $order ): void
	{
		$this->order = $order;
	}

}