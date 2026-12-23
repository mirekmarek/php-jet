<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


class MVC_Base_LocalizedData extends BaseObject implements MVC_Base_LocalizedData_Interface, Form_Definition_Interface
{
	use Form_Definition_Trait;
	
	protected ?MVC_Base_Interface $__base = null;
	protected ?Locale $__locale = null;
	
	#[Form_Definition(
		type: Form_Field::TYPE_CHECKBOX,
		label: 'is active'
	)]
	protected bool $is_active = true;
	#[Form_Definition(
		type: Form_Field::TYPE_CHECKBOX,
		label: 'SSL required'
	)]
	protected bool $SSL_required = false;
	
	
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Title:'
	)]
	protected string $title = '';

	/**
	 * @var array<MVC_Base_LocalizedData_URL_Interface>
	 */
	#[Form_Definition(is_sub_forms:true)]
	protected array $URLs = [];

	/**
	 * @var array<MVC_Base_LocalizedData_MetaTag_Interface>
	 */
	#[Form_Definition(
		type: Form_Field::TYPE_META_TAGS,
		label: 'Default Meta Tags:'
	)]
	protected array $default_meta_tags = [];
	
	/**
	 * @var array<string,mixed>
	 */
	#[Form_Definition(
		type: Form_Field::TYPE_ASSOC_ARRAY,
		label: 'Parameters:'
	)]
	protected array $parameters = [];

	/**
	 * @param MVC_Base_Interface $base
	 * @param Locale $locale
	 * @param array<string,mixed> $data
	 *
	 * @return MVC_Base_LocalizedData_Interface
	 */
	public static function _createByData( MVC_Base_Interface $base, Locale $locale, array $data ): MVC_Base_LocalizedData_Interface
	{
		$ld = Factory_MVC::getBaseLocalizedInstance();

		$ld->setBase( $base );
		$ld->setLocale( $locale );
		
		/** @phpstan-ignore method.notFound */
		$ld->setData( $data );

		return $ld;
	}

	/**
	 * @param array<string,mixed> $data
	 */
	protected function setData( array $data ): void
	{
		
		if( isset( $data['default_meta_tags'] ) ) {
			$this->setDefaultMetaTags( $data['default_meta_tags'] );
			unset( $data['default_meta_tags'] );
		}
		if( isset( $data['URLs'] ) ) {
			$this->setURLs( $data['URLs'] );
			unset( $data['URLs'] );
		}

		foreach( $data as $key => $val ) {
			$this->{$key} = $val;
		}
	}
	
	public function getBase(): MVC_Base_Interface
	{
		return $this->__base;
	}

	public function setBase( MVC_Base_Interface $base ): void
	{
		$this->__base = $base;
	}

	public function getLocale(): Locale
	{
		return $this->__locale;
	}

	public function setLocale( Locale $locale ): void
	{
		$this->__locale = $locale;
	}
	
	public function getIsActive(): bool
	{
		return $this->is_active;
	}
	
	public function setIsActive( bool $is_active ): void
	{
		$this->is_active = $is_active;
	}

	public function getTitle(): string
	{
		return $this->title;
	}

	public function setTitle( string $title ): void
	{
		$this->title = $title;
	}
	
	/**
	 * @return array<string>
	 */
	public function getURLs(): array
	{
		$URLs = [];
		foreach($this->URLs as $URL) {
			$URL = $URL->toString();
			if($URL) {
				$URLs[] = $URL;
			}
		}
		
		return $URLs;
	}

	/**
	 * @param array<string> $URLs
	 */
	public function setURLs( array $URLs ): void
	{
		/**
		 * @var MVC_Base_LocalizedData_URL_Interface $class_name
		 */
		$class_name = Factory_MVC::getBaseLocalizedURLClassName();
		
		$this->URLs = [];
		
		foreach( $URLs as $i => $URL ) {
			$this->URLs[] = $class_name::_createByData( $this, $URL );
		}
	}
	
	public function getDefaultURL(): string
	{
		return $this->URLs[0]->toString();
	}
	
	public function getSSLRequired(): bool
	{
		if( $this->__base->getSSLRequired() ) {
			return true;
		}

		return $this->SSL_required;
	}

	public function setSSLRequired( bool $SSL_required ): void
	{
		$this->SSL_required = $SSL_required;
	}


	/**
	 * @return array<MVC_Base_LocalizedData_MetaTag_Interface>
	 */
	public function getDefaultMetaTags(): array
	{
		return $this->default_meta_tags;
	}

	/**
	 * @param array<MVC_Base_LocalizedData_MetaTag_Interface|array<string,string>> $default_meta_tags
	 */
	public function setDefaultMetaTags( array $default_meta_tags ): void
	{
		$this->default_meta_tags = [];
		
		/**
		 * @var MVC_Base_LocalizedData_MetaTag_Interface $class_name
		 */
		$class_name = Factory_MVC::getBaseLocalizedMetaTagClassName();
		
		
		foreach( $default_meta_tags as $default_meta_tag ) {
			if(is_array($default_meta_tag)) {
				$default_meta_tag = $class_name::_createByData( $this, $default_meta_tag );
			}
			
			$this->addDefaultMetaTag( $default_meta_tag );
		}
	}

	public function addDefaultMetaTag( MVC_Base_LocalizedData_MetaTag_Interface $default_meta_tag ): void
	{
		$this->default_meta_tags[] = $default_meta_tag;
	}

	public function removeDefaultMetaTag( int $index ): void
	{
		unset( $this->default_meta_tags[$index] );
	}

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


	/**
	 * @return array<string,mixed>
	 */
	public function toArray(): array
	{
		$data = get_object_vars( $this );
		foreach( $data as $k => $v ) {
			if( $k[0] == '_' ) {
				unset( $data[$k] );
			}
		}
		
		$data['URLs'] = $this->getURLs();
		
		$data['default_meta_tags'] = [];
		foreach( $this->default_meta_tags as $meta_tag ) {
			$data['default_meta_tags'][] = $meta_tag->toArray();
		}


		return $data;
	}
	
	/**
	 * @param array<string, mixed> $data
	 */
	public function __unserialize( array $data ): void
	{
		foreach( $data as $property => $value ) {
			$this->{$property} = $value;
		}
		
		foreach( $this->default_meta_tags as $mt ) {
			$mt->setLocalizedData( $this );
		}
	}
	
}