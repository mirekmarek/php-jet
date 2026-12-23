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
interface MVC_Base_Interface
{
	/**
	 * @return array<string,MVC_Base_Interface>
	 */
	public static function _getBases(): array;

	public static function _get( string $id ): static|null;
	
	/**
	 * @param array<string,mixed> $data
	 *
	 * @return static
	 */
	public static function _createByData( array $data ): static;
	
	/**
	 * @return array<string,string>
	 */
	public static function _getUrlMap(): array;
	
	public function setId( string $id ): void;

	public function getId(): string;

	public function getName(): string;

	public function setName( string $name ): void;


	public function setIsSecret( bool $is_secret ): void;

	public function getIsSecret(): bool;
	
	public function getSSLRequired(): bool;

	public function setSSLRequired( bool $SSL_required ): void;

	public function getIsDefault(): bool;

	public function setIsDefault( bool $is_default ): void;
	
	public function setRedirectToDefaultURL( bool $redirect_to_default_url ): void;
	
	public function getRedirectToDefaultURL(): bool;

	public function getIsActive(): bool;

	public function setIsActive( bool $is_active ): void;

	public function setInitializer( callable $initializer ): void;

	public function getInitializer(): callable|null;

	public function setBasePath( string $path ): void;

	public function getBasePath(): string;

	public function getPagesDataPath( ?Locale $locale = null ): string;

	public function setLayoutsPath( string $path ): void;

	public function getLayoutsPath(): string;

	public function setViewsPath( string $path ): void;

	public function getViewsPath(): string;


	public function getDefaultLocale(): Locale|null;

	public function getHasLocale( Locale $locale ): bool;

	public function getLocalizedData( Locale $locale ): MVC_Base_LocalizedData_Interface;


	/**
	 *
	 *
	 * @param bool $get_as_string (optional, default: false)
	 *
	 * @return array<string,Locale|string>
	 */
	public function getLocales( bool $get_as_string = false ): array;

	/**
	 *
	 *
	 * @param bool $get_as_string (optional, default: false)
	 *
	 * @return array<string,Locale|string>
	 */
	public function getActiveLocales( bool $get_as_string = false ): array;


	/**
	 * @param array<int,string> $order
	 */
	public function sortLocales( array $order ): void;
	
	public function addLocale( Locale $locale ): MVC_Base_LocalizedData_Interface;

	public function removeLocale( Locale $locale ): void;

	public function getHomepage( ?Locale $locale = null ): MVC_Page_Interface;
	
	/**
	 * @return array<string,string>
	 */
	public function getLayoutsList(): array;
	
	/**
	 * @param string $layout_script_name
	 * @return array<string,string>
	 */
	public function getLayoutOutputPositions( string $layout_script_name ): array;
	
	public function saveDataFile(): void;

	/**
	 * @return array<string,mixed>
	 */
	public function toArray(): array;
	
	public function getEditForm(): Form;
	
	public function catchEditForm(): bool;
	
	
	public function create( string $template_dir_path='' ): void;
	
	public function createLocale( Locale $locale, string $template_dir_path='' ): void;
}