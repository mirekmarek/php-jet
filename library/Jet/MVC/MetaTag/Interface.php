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
interface MVC_MetaTag_Interface
{
	
	public function __toString(): string;
	public function toString(): string;
	public function getAttribute(): string;
	public function setAttribute( string $attribute ): void;
	public function getAttributeValue(): string;
	public function setAttributeValue( string $attribute_value ): void;
	public function getContent(): string;
	public function setContent( string $content ): void;
	
	/**
	 * @return array<string,string>
	 */
	public function toArray(): array;
}