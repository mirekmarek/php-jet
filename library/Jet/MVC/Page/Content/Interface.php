<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

/**
 * Class MVC_Page_Content_Interface
 *
 */
interface MVC_Page_Content_Interface
{

	/**
	 * @param MVC_Page_Interface $page
	 * @param array<string,mixed> $data
	 *
	 * @return MVC_Page_Content_Interface
	 */
	public static function _createByData( MVC_Page_Interface $page, array $data ): MVC_Page_Content_Interface;

	public function setPage( MVC_Page_Interface $page ): void;
	public function getPage(): MVC_Page_Interface;
	
	public function setContentType( string $type ): void;
	public function getContentType(): string;
	
	public function setControllerClass( string $controller_class ): void;
	public function getControllerClass(): string;
	public function setControllerName( string $controller_name ): void;
	public function getControllerName(): string;
	
	public function getModuleName(): string;
	public function setModuleName( string $module_name ): void;
	public function getModuleInstance(): Application_Module|false;
	
	public function getControllerAction(): string|false;
	public function setControllerAction( string $controller_action ): void;

	/**
	 * @return array<string,mixed>
	 */
	public function getParameters(): array;

	/**
	 * @param array<string,mixed> $parameters
	 */
	public function setParameters( array $parameters ): void;
	public function getParameter( string $key, mixed $default_value = null ): mixed;
	public function setParameter( string $key, mixed $value ): void;
	public function parameterExists( string $key ): bool;
	public function setIsCacheable( bool $state ): void;
	public function isCacheable(): bool;
	public function saveOutputCache( string $output ): void;
	public function loadOutputCache(): bool;
	
	public function output( string $output ): void;

	/**
	 * @deprecated
	 * @return string|callable
	 */
	public function getOutput(): string|callable;

	/**
	 * @deprecated
	 * @param string $output
	 */
	public function setOutput( string $output ): void;
	
	public function getOutputPosition(): string;
	public function setOutputPosition( string $output_position ): void;
	public function getOutputPositionOrder(): int;
	public function setOutputPositionOrder( int $output_position_order ): void;
	
	public function getControllerInstance(): MVC_Controller|false;
	
	public function getStaticOutput(): string;
	public function setStaticOutput( string $static_output ): void;
	
	/**
	 * @return array<string>|null
	 */
	public function getOutputGeneratorCallback(): ?array;
	/**
	 * @param array<string>|null $output_generator_callback
	 * @return void
	 */
	public function setOutputGeneratorCallback( ?array $output_generator_callback ): void;
	
	
	public function skipDispatch(): void;
	
	public function dispatch(): void;

	/**
	 * @return array<string,mixed>
	 */
	public function toArray(): array;
	
	
	public function getEditForm() : Form;
	public function catchEditForm() : bool;

	
}