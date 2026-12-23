<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

trait MVC_Page_Trait_URL
{
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'URL:',
		default_value_getter_name: 'getRelativePathFragmentDecoded',
		setter_name: 'setRelativePathFragmentDecoded',
		creator: ['this','createRelativePathFragmentFormField']
	)]
	protected string $relative_path_fragment = '';

	protected string $relative_path = '';


	/**
	 * @param string|null|false $schema
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	protected function _createURL( string|null|false $schema, array $path_fragments, array $GET_params ): string
	{
		$base = $this->getBase();


		$URL = $base->getLocalizedData( $this->locale )->getDefaultURL() . $this->relative_path;

		if( $schema === false ) {
			$URL = (string)strchr( $URL, '/' );
		} else {
			if( $schema === null ) {
				if( $this->getSSLRequired() ) {
					$schema = 'https';
				} else {
					$schema = 'http';
				}
			}

			if( !$schema ) {
				$URL = '//' . $URL;

			} else {
				$URL = $schema . '://' . $URL;
			}
		}


		if( $path_fragments ) {

			$_path_fragments = $path_fragments;
			$path_fragments = [];
			$p = '';
			foreach( $_path_fragments as $p ) {
				if( !$p ) {
					continue;
				}
				$p = rawurlencode( $p );
				$p = str_replace( '%3A', ':', $p );

				$path_fragments[] = $p;

			}

			$do_not_add_slash = false;


			if( str_contains( $p, '.' ) ) {
				$do_not_add_slash = true;
			}

			$path_fragments = implode( '/', $path_fragments );
			
			if( !str_ends_with($URL, '/') ) {
				$URL .= '/';
			}


			$URL .= $path_fragments;

			if(
				SysConf_Jet_MVC::getForceSlashOnURLEnd() &&
				!$do_not_add_slash
			) {
				$URL .= '/';
			}
		} else {
			if(
				$this->relative_path &&
				SysConf_Jet_MVC::getForceSlashOnURLEnd()
			) {
				$URL .= '/';
			}

		}

		if( $GET_params ) {
			foreach( $GET_params as $k => $v ) {
				if( is_object( $v ) ) {
					/** @phpstan-ignore cast.string */
					$GET_params[$k] = (string)$v;
				}
			}

			$query = http_build_query( $GET_params );

			$URL .= '?' . $query;
		}

		return $URL;

	}


	/**
	 *
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	public function getURL( array $path_fragments = [], array $GET_params = [] ): string
	{
		return $this->_createURL( null, $path_fragments, $GET_params );
	}

	/**
	 *
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	public function getURLPath( array $path_fragments = [], array $GET_params = [] ): string
	{
		return $this->_createURL( false, $path_fragments, $GET_params );
	}


	/**
	 *
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	public function getNonSchemaURL( array $path_fragments = [], array $GET_params = [] ): string
	{
		return $this->_createURL( '', $path_fragments, $GET_params );
	}

	/**
	 *
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	public function getNonSslURL( array $path_fragments = [], array $GET_params = [] ): string
	{
		return $this->_createURL( 'http', $path_fragments, $GET_params );
	}

	/**
	 *
	 * @param array<string> $path_fragments
	 * @param array<string,mixed> $GET_params
	 *
	 * @return string
	 */
	public function getSslURL( array $path_fragments = [], array $GET_params = [] ): string
	{
		return $this->_createURL( 'https', $path_fragments, $GET_params );
	}

	public function setRelativePathFragment( string $relative_path_fragment ): void
	{
		$this->relative_path_fragment = $relative_path_fragment;


		$parent = $this->getParent();
		if(
			$parent &&
			$parent->getRelativePath()
		) {
			$this->relative_path = $parent->getRelativePath() . '/' . $this->relative_path_fragment;
		} else {
			$this->relative_path = $this->relative_path_fragment;

		}

		foreach( $this->getChildren() as $ch ) {
			$ch->setRelativePathFragment( $ch->getRelativePathFragment() );

		}
	}


	public function getRelativePathFragment(): string
	{
		return $this->relative_path_fragment;
	}

	public function setRelativePathFragmentDecoded( string $relative_path_fragment_decoded ) : void
	{
		$this->setRelativePathFragment( rawurlencode( $relative_path_fragment_decoded ) );
	}
	
	public function getRelativePathFragmentDecoded() : string
	{
		return trim(rawurldecode( $this->getRelativePathFragment() ), '/');
	}
	

	public function getRelativePath(): string
	{
		return $this->relative_path;
	}


	public function setRelativePath( string $relative_path ): void
	{
		$this->relative_path = $relative_path;
	}
	
	public function createRelativePathFragmentFormField( Form_Field $form_field ) : Form_Field
	{
		if( $this->getId() == MVC::HOMEPAGE_ID ) {
			$form_field->setIsRequired( false );
			$form_field->setFieldValueCatcher(function() {});
			return $form_field;
		}
		
		
		$form_field->setIsRequired( true );
		$form_field->setErrorMessages( [
			Form_Field::ERROR_CODE_EMPTY => 'Please enter URL part',
			'uri_is_not_unique' => 'URL conflicts with page <b>%page%</b>',
		] );
		$form_field->setValidator( function( Form_Field $field ) {
			return static::validateURLPathFragment( $field, $this->getParent(), $this->getId() );
		} );
		
		return $form_field;
		
	}
	
	public static function validateURLPathFragment( Form_Field $field, MVC_Page_Interface $parent, ?string $this_id=null  ) : bool
	{
		$value = $field->getValue();
		
		//$value = Data_Text::removeAccents( $value );
		$value = mb_strtolower( $value );
		
		$value = str_replace( ' ', '-', $value );
		//$value = preg_replace( '/[^a-z0-9-]/i', '', $value );
		$value = preg_replace( '/[^\p{L}0-9\-]/u', '', $value );
		
		$value = preg_replace( '~([-]{2,})~', '-', $value );
		
		$field->setValue( $value );
		
		
		if( !$value ) {
			$field->setError( Form_Field::ERROR_CODE_EMPTY );
			return false;
		}
		
		foreach( $parent->getChildren() as $ch ) {
			if( $ch->getId() == $this_id ) {
				continue;
			}
			
			if( $ch->getRelativePathFragment() == $value ) {
				$field->setError( 'uri_is_not_unique', [
					'page' => $ch->getName()
				] );
				
				return false;
			}
		}
		
		return true;
		
	}

}