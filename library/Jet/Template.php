<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


abstract class Template {
	
	protected Locale $locale;
	protected string $specification = '';
	
	/**
	 * @var array<Template_Property>
	 */
	protected ?array $properties = null;
	
	/**
	 * @var array<Template_Block>
	 */
	protected ?array $blocks = null;
	
	/**
	 * @var array<Template_Condition>
	 */
	protected ?array $conditions = null;
	
	
	public function __construct()
	{
	}
	
	protected function initialize( Locale $locale, string $specification = '' ) : void
	{
		$this->locale = $locale;
		$this->specification = $specification;
		
	}
	
	protected function _initParams() : void
	{
		if($this->properties!==null) {
			return;
		}
		
		$this->properties = [];
		$this->blocks = [];
		$this->conditions = [];
		
		$this->initParams();
	}
	
	abstract protected function initParams() : void;
	abstract public function initTest( Locale $locale, string $specification='' ) : void;
	
	abstract public function getInternalName(): string;
	abstract public function getInternalDescription(): string;
	
	/**
	 * @return array<Template_Property>
	 */
	public function getProperties(): array
	{
		$this->_initParams();
		
		return $this->properties;
	}
	
	/**
	 * @return array<Template_Block>
	 */
	public function getBlocks(): array
	{
		$this->_initParams();
		
		return $this->blocks;
	}
	
	/**
	 * @return array<Template_Condition>
	 */
	public function getConditions(): array
	{
		$this->_initParams();
		
		return $this->conditions;
	}
	
	public function addCondition( string $name, string $description ) : Template_Condition
	{
		$condition = new Template_Condition();
		$condition->setName( $name );
		$condition->setDescription( $description );
		$this->conditions[$condition->getName()] = $condition;
		
		return $condition;
	}
	
	
	public function addProperty( string $name, string $description ) : Template_Property
	{
		$property = new Template_Property();
		$property->setName( $name );
		$property->setDescription( $description );
		$this->properties[$property->getName()] = $property;
		
		return $property;
	}
	
	public function addPropertyBlock( string $name, string $description ) : Template_Block
	{
		$block = new Template_Block();
		$block->setName( $name );
		$block->setDescription( $description );
		$this->blocks[$block->getName()] = $block;
		
		return $block;
	}
	
	
	public function process( string $text ) : string
	{
		$processed = $text;
		
		foreach($this->getConditions() as $condition) {
			$condition->process( $processed );
		}
		
		foreach($this->getProperties() as $property) {
			$property->process( $processed );
		}
		
		foreach($this->getBlocks() as $block ) {
			$block->process( $processed );
		}
		
		return $processed;
	}
	
}