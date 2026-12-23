<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


trait MVC_Page_Trait_Parameters
{
	/**
	 * @var array<string,mixed>
	 */
	#[Form_Definition(
		type: Form_Field::TYPE_ASSOC_ARRAY,
		label: 'Parameters:',
	)]
	protected array $parameters = [];


	/**
	 * @return array<string,mixed>
	 */
	public function getParameters(): array
	{
		return $this->parameters;
	}

	/**
	 * @param array<string,mixed> $parameters
	 */
	public function setParameters( array $parameters ): void
	{
		$this->parameters = $parameters;
	}

	public function getParameter( string $key, mixed $default_value = null ): mixed
	{
		if( !array_key_exists( $key, $this->parameters ) ) {
			return $default_value;
		}

		return $this->parameters[$key];
	}

	public function setParameter( string $key, mixed $value ): void
	{
		$this->parameters[$key] = $value;
	}

	public function parameterExists( string $key ): bool
	{
		return array_key_exists( $key, $this->parameters );
	}

}