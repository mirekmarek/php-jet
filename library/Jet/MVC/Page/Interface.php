<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


interface MVC_Page_Interface
{
	/**
	 * @param MVC_Base_Interface $base
	 * @param Locale $locale
	 *
	 * @return array<string,string>
	 */
	public static function _getRelativePathMap( MVC_Base_Interface $base, Locale $locale ): array;


	/**
	 * @param MVC_Base_Interface $base
	 * @param Locale $locale
	 * @param array<string,mixed> $data
	 *
	 * @return static
	 */
	public static function _createByData( MVC_Base_Interface $base, Locale $locale, array $data ): static;
	public static function _get( string $page_id, Locale $locale, string $base_id ): static|null;
	
	/**
	 * @param Application_Module_Manifest $module_manifest
	 * @return array<MVC_Page_Interface>
	 */
	public static function getModulePages( Application_Module_Manifest $module_manifest ) : array;
	
	public function saveModulePage( Application_Module_Manifest $module_manifest ) : void;
	
	public function getBaseId(): string;
	public function setBaseId( string $base_id ): void;
	public function setBase( MVC_Base_Interface $base ): void;
	public function getBase(): MVC_Base_Interface;

	public function setLocale( Locale $locale ): void;
	public function getLocale(): Locale;

	public function setId( string $id ) : void;
	public function getId(): string;
	public function getKey(): string;
	
	public function getSourceModuleName(): string;
	public function setSourceModuleName( string $source_module_name ): void;
	

	public function isCurrent(): bool;
	public function isInCurrentPath(): bool;
	
	public function setParentId( string $page_id ) : void;

	public function getParent(): static|null;

	/**
	 * @return array<string>
	 */
	public function getPath(): array;

	/**
	 * @return array<string>
	 */
	public function getChildrenIds(): array;

	/**
	 * @return array<string>
	 */
	public function getChildrenKeys(): array;

	/**
	 * @return array<static>
	 */
	public function getChildren(): array;

	public function getName(): string;
	public function setName( string $name ): void;

	public function getIsDeactivatedByDefault(): bool;
	public function getIsActive(): bool;
	public function setIsActive( bool $is_active ): void;

	public function isSSLRequiredByDefault(): bool;
	public function getSSLRequired(): bool;
	public function setSSLRequired( bool $SSL_required ): void;

	
	public function setIsSecret( bool $is_secret ): void;
	public function isSecretByDefault(): bool;
	public function getIsSecret(): bool;

	public function getOrder(): int;
	public function setOrder( int $order ): void;

	public function setRelativePathFragment( string $relative_path_fragment ): void;
	public function getRelativePathFragment(): string;

	public function getRelativePath(): string;
	public function setRelativePath( string $relative_path ): void;

	public function getTitle(): string;
	public function setTitle( string $title ): void;

	public function getIcon(): string;
	public function setIcon( string $icon ): void;

	public function getMenuTitle(): string;
	public function setMenuTitle( string $menu_title ): void;

	public function getBreadcrumbTitle(): string;
	public function setBreadcrumbTitle( string $breadcrumb_title ): void;

	/**
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	public function getURL( array $path_fragments = [], array $GET_params = [] ): string;

	/**
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	public function getURLPath( array $path_fragments = [], array $GET_params = [] ): string;

	/**
	 *
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	public function getNonSchemaURL( array $path_fragments = [], array $GET_params = [] ): string;

	/**
	 *
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	public function getNonSslURL( array $path_fragments = [], array $GET_params = [] ): string;

	/**
	 *
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	public function getSslURL( array $path_fragments = [], array $GET_params = [] ): string;

	public function getLayoutsPath(): string;
	public function getLayoutScriptName(): string;
	public function setLayoutScriptName( string $layout_script_name ): void;
	public function initializeLayout(): void;

	/**
	 * @return array<string>
	 */
	public function getHttpHeaders(): array;

	/**
	 * @param array<string> $http_headers
	 */
	public function setHttpHeaders( array $http_headers ): void;

	/**
	 * @return array<MVC_Page_MetaTag_Interface>
	 */
	public function getMetaTags(): array;

	public function addMetaTag( MVC_Page_MetaTag_Interface $meta_tag ): void;
	public function setMetaTag( string $attribute, string $attribute_value, string $content ) : void;
	
	/**
	 * @param array<MVC_Page_MetaTag_Interface|array<string,string>> $meta_tags
	 */
	public function setMetaTags( array $meta_tags ): void;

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
	
	public function getContentType() : string;
	public function setContentType( string $content_type ) : void;
	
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
	
	
	/**
	 * @deprecated
	 * @param string|callable $output
	 */
	public function setOutput( string|callable $output ): void;

	/**
	 * @deprecated
	 * @return string|callable|null
	 */
	public function getOutput(): string|callable|null;

	/**
	 * @return array<int,MVC_Page_Content_Interface>
	 */
	public function getContent(): array;

	public function addContent( MVC_Page_Content_Interface $content ): void;
	public function removeContent( int $index ): void;

	/**
	 * @param array<int,MVC_Page_Content_Interface> $contents
	 */
	public function setContent( array $contents ): void;
	
	public function sortContent() : void;

	public function resolve(): bool;

	public function handleHttpHeaders(): void;

	public function authorize(): bool;
	public function accessAllowed(): bool;


	public function render(): string;

	public function setDataFilePath( string $data_file_path ): void;

	public function getDataFilePath( bool $actualized = false ): string;

	public function getDataDirPath( bool $actualized = false ): string;
	public function saveDataFile(): void;

	public function getCacheContext(): string;
	public function setCacheContext( string $cache_context ): void;
	
	public function getPropertiesEditForm() : Form;
	public function catchPropertiesEditForm() : bool;
	
	public function getStaticOutputEditForm() : Form;
	public function catchStaticOutputEditForm() : bool;
	
	public function getCallbackEditForm() : Form;
	public function catchCallbackEditForm() : bool;
	
	public function create( MVC_Page_Interface $parent,
	                        string $id,
	                        string $name,
	                        string $relative_path_fragment,
	): void;
	
	public function delete() : void;
	
	public static function validateURLPathFragment( Form_Field $field, MVC_Page_Interface $parent, ?string $this_id=null  ) : bool;
	
}