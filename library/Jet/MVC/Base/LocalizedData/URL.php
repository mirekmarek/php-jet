<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;



class MVC_Base_LocalizedData_URL extends BaseObject implements MVC_Base_LocalizedData_URL_Interface, Form_Definition_Interface
{
	use Form_Definition_Trait;
	
	protected ?MVC_Base_LocalizedData_Interface $__localized_data = null;
	
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: '',
		error_messages: [
			Form_Field::ERROR_CODE_EMPTY => 'Please enter at least one URL',
			'url_is_not_unique'          => 'URL conflicts with base <b>%base_name%</b> <b>%locale%</b>',
			'url_is_not_unique_in_self'  => 'URL conflicts with locale <b>%locale%</b>',
		],
		creator: ['this','formFieldCreator']
	)]
	protected string $URL = '';
	
	
	public static function _createByData( MVC_Base_LocalizedData_Interface $localized_data, string $URL ): static
	{
		$URL = static::normalize( $URL );
		
		/** @phpstan-ignore new.static */
		$i = new static();
		$i->setLocalizedData( $localized_data );
		$i->URL = $URL;
		
		return $i;
	}

	
	public function getLocalizedData(): MVC_Base_LocalizedData_Interface
	{
		return $this->__localized_data;
	}
	
	public function setLocalizedData( MVC_Base_LocalizedData_Interface $localized_data ): void
	{
		$this->__localized_data = $localized_data;
	}
	
	
	public function __toString(): string
	{
		return $this->toString();
	}
	
	public function toString(): string
	{
		return $this->getURL();
	}
	
	public function setURL( string $URL ): void
	{
		$this->URL = $URL;
	}
	
	
	public function getURL(): string
	{
		return $this->URL;
	}
	
	public static function normalize( string $URL ) : string
	{
		if(!$URL) {
			return '';
		}
		
		$value = strtolower( $URL );
		$value = str_replace( 'http://', '', $value );
		$value = str_replace( 'https://', '', $value );
		$value = preg_replace( '/[^a-z0-9-.\/:]/i', '', $value );
		$value = preg_replace( '~([/]{2,})~', '/', $value );
		$value = preg_replace( '~([.]{2,})~', '.', $value );
		
		$value = trim( $value, '/' );
		$value .= '/';

		return $value;
	}
	
	public function formFieldCreator( Form_Field_Input $field ) : Form_Field_Input
	{
		
		$field->setValidator( function( Form_Field $field ) {
			$ld = $this->getLocalizedData();
			$base = $ld->getBase();
			
			$value = $field->getValue();
			if( !$value ) {
				return true;
			}
			
			$value = static::normalize( $value );
			
			$field->setValue( $value );
			
			foreach( MVC::getBases() as $e_base ) {
				if( $e_base->getId() == $base->getId() ) {
					continue;
				}
				
				foreach( $e_base->getLocales() as $locale ) {
					/** @var Locale $locale */
					$e_ld = $e_base->getLocalizedData( $locale );
					
					if( in_array( $value, $e_ld->getURLs() ) ) {
						
						$field->setError(
							'url_is_not_unique',
							[
								'base_name' => $e_base->getName(),
								'locale'    => $locale->getName()
							]
						);
						
						return false;
					}
				}
			}
			
			return true;
		} );
		
		
		return $field;
	}
}