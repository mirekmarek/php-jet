<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Data_Text;
use Jet\DataModel;
use Jet\DataModel_Definition;
use RuntimeException;

trait Entity_HasURL_Trait
{
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255,
		is_key: true
	)]
	protected string $URI_fragment = '';
	
	public function getURIFragment(): string
	{
		return $this->URI_fragment;
	}
	
	public static function getURIFragmentSuffix(): string
	{
		return Entity_Definition::get( static::class )->attribute('URI_fragment_suffix', '');
	}
	
	public static function getURIFragmentRemoveAccents(): bool
	{
		return Entity_Definition::get( static::class )->attribute('URI_fragment_remove_accents', true);
	}
	
	public static function getURIFragmentMaxLength(): int
	{
		return (int)Entity_Definition::get( static::class )->attribute('URI_fragment_max_length', 255);
	}
	
	
	
	
	public function generateUrlFragment( string $URI_fragment ): string {
		$suffix = static::getURIFragmentSuffix();
		$remove_accents = static::getURIFragmentRemoveAccents();
		$max_length = static::getURIFragmentMaxLength();
		
		
		if( $remove_accents ) {
			$URI_fragment = Data_Text::removeAccents( $URI_fragment );
		}
		
		$URI_fragment = mb_strtolower( $URI_fragment, 'UTF-8' );
		
		$URI_fragment = preg_replace( '/\s+/u', '-', $URI_fragment ) ?? '';
		$URI_fragment = preg_replace( '/[^\p{L}\p{N}_-]+/u', '', $URI_fragment ) ?? '';
		
		$URI_fragment = preg_replace( '/-{2,}/', '-', $URI_fragment ) ?? '';
		$URI_fragment = trim( $URI_fragment, '-' );
		
		if( $URI_fragment === '' ) {
			$URI_fragment = 'item';
		}
		
		$base_max_length = max( 1, $max_length - mb_strlen( $suffix, 'UTF-8' ) );
		$URI_fragment = mb_substr( $URI_fragment, 0, $base_max_length, 'UTF-8' );
		$URI_fragment = rtrim( $URI_fragment, '-' );
		
		if( !$remove_accents ) {
			while( strlen( rawurlencode( $URI_fragment ) . $suffix ) > $max_length && $URI_fragment !== '' ) {
				$URI_fragment = mb_substr( $URI_fragment, 0, -1, 'UTF-8' );
			}
			$URI_fragment = rawurlencode( $URI_fragment );
		}
		
		if( !$this->generateUrlFragmentExistsChecker( $URI_fragment . $suffix ) ) {
			return $URI_fragment . $suffix;
		}
		
		$max_suffix_no = 9999;
		$reserved_tail = strlen( '-' . $max_suffix_no ) + strlen( $suffix );
		$id_max_length = max( 1, $max_length - $reserved_tail );
		
		if( $remove_accents ) {
			$base_id = rtrim( mb_substr( $URI_fragment, 0, $id_max_length, 'UTF-8' ), '-' );
		} else {
			$decoded_base = rawurldecode( $URI_fragment );
			while( strlen( rawurlencode( $decoded_base ) ) > $id_max_length && $decoded_base !== '' ) {
				$decoded_base = mb_substr( $decoded_base, 0, -1, 'UTF-8' );
			}
			$base_id = rawurlencode( rtrim( $decoded_base, '-' ) );
		}
		
		for( $c = 1; $c <= $max_suffix_no; $c++ ) {
			$candidate = $base_id . '-' . $c;
			
			if( !$this->generateUrlFragmentExistsChecker( $candidate . $suffix ) ) {
				return $candidate . $suffix;
			}
		}
		
		throw new RuntimeException( sprintf( 'Unable to generate unique URL fragment for "%s".', $URI_fragment ) );
	}
	
}