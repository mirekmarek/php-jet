<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetStudioModule\Bases;

use Jet\Factory_MVC;
use Jet\Form;
use Jet\Form_Field;
use Jet\Form_Field_Hidden;
use Jet\Form_Field_Input;

use Jet\Http_Headers;
use Jet\Http_Request;
use Jet\Locale;
use Jet\MVC;
use Jet\MVC_Base_Interface;
use Jet\Tr;
use Jet\UI_messages;
use JetStudio\JetStudio;
use Throwable;

class Handler_CreateNew
{
	
	protected static ?Form $form = null;
	/**
	 * @var array<string,Locale>
	 */
	protected static ?array $selected_locales = null;
	
	
	/**
	 * @return array<string,Locale>
	 */
	public static function getAllLocales() : array
	{
		$all_locales = [];
		foreach( Locale::getAllLocalesList() as $l => $name ) {
			$all_locales[$l] = new Locale($l);
		}
		
		return $all_locales;
	}
	
	public static function getDefaultLocales( bool $as_string = false ): array
	{
		$locales = [];
		
		foreach( MVC::getBases() as $base ) {
			if($base->getIsDefault()) {
				foreach( $base->getLocales() as $locale ) {
					$locale_str = (string)$locale;
					
					$locales[$locale_str] = $as_string ? $locale_str : $locale;
				}
				
				break;
			}
		}
		
		return $locales;
	}
	
	/**
	 * @return array<string,Locale>
	 */
	public static function getSelectedLocales( bool $as_string = false ) : array
	{
		if(static::$selected_locales===null) {
			
			static::$selected_locales = [];
			foreach( explode(',', Http_Request::POST()->getString('locales')) as $locale_str ) {
				if( !$locale_str ) {
					continue;
				}
				
				$locale = new Locale( $locale_str );
				
				static::$selected_locales[$locale_str] = $locale;
			}
			
			if(!static::$selected_locales) {
				static::$selected_locales = static::getDefaultLocales( false );
			}
		}
		
		if($as_string) {
			$selected_locales = [];
			
			foreach(static::$selected_locales as $locale) {
				$selected_locales[$locale->toString()] = $locale->toString();
			}
			
			return $selected_locales;
		}
		
		return static::$selected_locales;
	}
	
	
	public static function getForm(): Form
	{
		if( !static::$form ) {
			
			$form = new Form( 'base_create_form', []);
			
			
			$name_field = new Form_Field_Input( 'name', 'Name:' );
			$name_field->setIsRequired( true );
			$name_field->setErrorMessages( [
				Form_Field::ERROR_CODE_EMPTY => 'Please enter base name'
			] );
			$form->addField( $name_field );
			
			$id_field = new Form_Field_Input( 'id', 'Identifier:' );
			$id_field->setIsRequired( true );
			$id_field->setErrorMessages( [
				Form_Field::ERROR_CODE_EMPTY          => 'Please enter base identifier',
				Form_Field::ERROR_CODE_INVALID_FORMAT => 'Invalid identifier format',
				'base_id_is_not_unique'                     => 'Base with the identifier already exists',
			] );
			$id_field->setValidator( function( Form_Field $field ) {
				$id = $field->getValue();
				
				if(
					!preg_match( '/^[a-zA-Z0-9\-]{2,}$/i', $id ) ||
					str_contains( $id, '--' )
				) {
					$field->setError( Form_Field::ERROR_CODE_INVALID_FORMAT );
					
					return false;
				}
				
				if( Main::baseExists( $id ) ) {
					$field->setError('base_id_is_not_unique');
					
					return false;
				}
				
				return true;
				
			} );
			$form->addField( $id_field );
			
			
			$locales_field = new Form_Field_Hidden( 'locales', '' );
			$locales_field->setDefaultValue( implode( ',', static::getSelectedLocales( true ) ) );
			$form->addField( $locales_field );
			
			
			$selected_locales = static::getSelectedLocales( true );
			foreach(Locale::getAllLocalesList() as $l=>$name) {
				$locale = new Locale($l);
				
				$URL_field = new Form_Field_Input( '/URLs/'.$locale, '' );
				
				
				if(isset($selected_locales[$l])) {
					$URL_field->setIsRequired( false );
					$URL_field->setErrorMessages( [
						Form_Field::ERROR_CODE_EMPTY          => 'Please enter base URL',
						Form_Field::ERROR_CODE_INVALID_FORMAT => 'Invalid URL format',
						'url_is_not_unique'                         => 'URL conflicts with base <b>%base_name%</b> <b>%locale%</b>',
						'url_is_not_unique_in_self'                 => 'URL conflicts with locale <b>%locale%</b>',
					] );
					
					$URL_field->setValidator( function( Form_Field $field ) use ($form) {
						$URL = $field->getValue();
						
						
						if( !preg_match( '/^[a-z0-9\-\/.]{2,}$/i', $URL ) ) {
							$field->setError( Form_Field::ERROR_CODE_INVALID_FORMAT );
							
							return false;
						}
						
						foreach( Main::getBases() as $e_base ) {
							foreach( $e_base->getLocales() as $locale ) {
								$e_ld = $e_base->getLocalizedData( $locale );
								
								if( in_array( $URL, $e_ld->getURLs() ) ) {
									$field->setError('url_is_not_unique', [
										'base_name' => $e_base->getName(),
										'locale'    => $locale->getName()
									]);
									return false;
								}
							}
						}
						
						
						foreach($form->getFields() as $URL_field) {
							if(
								!str_starts_with($URL_field->getName(),'/URLs/') ||
								$URL_field->getName()==$field->getName()
							) {
								continue;
							}
							
							if($URL_field->getValue()==$URL) {
								$conflict_locale = substr($URL_field->getName(), 6 );
								
								$field->setError('url_is_not_unique_in_self', [
									'locale' => $conflict_locale
								]);
								return false;
								
							}
						}
						
						return true;
						
					} );
				}
				
				$form->addField( $URL_field );
			}
			
			
			
			
			static::$form = $form;
		}
		
		return static::$form;
	}
	
	public static function handle(): bool|MVC_Base_Interface
	{
		$form = static::getForm();
		if(
			!$form->catchInput() ||
			!$form->validate()
		) {
			return false;
		}
		
		
		
		$base = Factory_MVC::getBaseInstance();
		
		$base->setId( $form->field( 'id' )->getValue() );
		$base->setName( $form->field( 'name' )->getValue() );
		$base->setIsActive( false );
		
		$default_added = false;
		foreach( static::getSelectedLocales() as $locale ) {
			
			$URL = $form->field('/URLs/'.$locale)->getValue();
			
			$ld = $base->addLocale( $locale );
			$ld->setIsActive( false );
			$ld->setURLs( [ $URL ] );
			
		}
		
		try {
			$base->create();
			$base->saveDataFile();
		} catch( Throwable $e ) {
			JetStudio::handleError( $e );
			
			return false;
		}
		
		UI_messages::success(
			Tr::_( 'Base <strong>%key%</strong> has been created', [
				'key' => $base->getName()
			] )
		);
		
		Http_Headers::movedTemporary( Main::getActionUrl( '', [], $base->getId() ) );
		
		
		return $base;
	}
	
}