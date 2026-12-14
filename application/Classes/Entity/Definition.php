<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Attribute;
use ReflectionClass;
use Jet\Attributes;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
class Entity_Definition
{
	/**
	 *
	 * @var array<string,static>
	 */
	protected static array $definitions = [];
	
	protected string $class_name;
	/** @phpstan-ignore missingType.generics */
	protected ReflectionClass $class_reflection;
	
	/**
	 * @var array<string,mixed>
	 */
	protected array $class_attributes = [];
	
	
	/**
	 * @param mixed ...$attributes
	 */
	public function __construct( ...$attributes )
	{
	}
	
	public static function get( string|object $class_name ): static
	{
		if(is_object($class_name)) {
			$class_name = get_class( $class_name );
		}
		
		if( !isset( static::$definitions[$class_name] ) ) {
			static::$definitions[$class_name] = new Entity_Definition();
			static::$definitions[$class_name]->init( $class_name );
		}
		
		return static::$definitions[$class_name];
	}
	
	public function init( string $class_name ) : void
	{
		$this->class_name = $class_name;
		/** @phpstan-ignore argument.type */
		$this->class_reflection = new ReflectionClass( $class_name );
		
		$this->class_attributes = Attributes::getClassDefinition(
			$this->class_reflection,
			static::class
		);
	}
	
	public function attribute( string $name, mixed $default_value=null ) : mixed
	{
		return $this->class_attributes[$name] ?? $default_value;
	}
	
	
}
