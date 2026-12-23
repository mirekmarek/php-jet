<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetStudioModule\Bases;

use Jet\Http_Request;

use Jet\MVC;
use Jet\MVC_Base_Interface;
use JetStudio\JetStudio;
use JetStudio\JetStudio_Module;

use JetStudio\JetStudio_Module_Manifest;
use Throwable;

/**
 *
 */
class Main extends JetStudio_Module
{
	protected static MVC_Base_Interface|false|null $current_base = null;
	
	
	public function __construct( JetStudio_Module_Manifest $manifest )
	{
		$this->manifest = $manifest;
	}
	
	public static function getActionUrl( string $action, array $custom_get_params = [], ?string $custom_base_id = null ) : string
	{
		
		$get_params = [];
		
		if($action!='create_new_base') {
			if( static::getCurrentBaseId() ) {
				$get_params['base'] = static::getCurrentBaseId();
			}
		}
		
		if( $custom_base_id !== null ) {
			$get_params['base'] = $custom_base_id;
			if( !$custom_base_id ) {
				unset( $get_params['base'] );
			}
		}
		
		if( $action ) {
			$get_params['action'] = $action;
		}
		
		if( $custom_get_params ) {
			foreach( $custom_get_params as $k => $v ) {
				$get_params[$k] = $v;
			}
		}
		
		return JetStudio::getModuleManifest('Bases')->getURL().'?'.http_build_query( $get_params );
	}
	
	
	/**
	 * @return array<string,MVC_Base_Interface>
	 */
	public static function getBases(): array
	{
		$bases = MVC::getBases();
		
		uasort( $bases, function(
			MVC_Base_Interface $a,
			MVC_Base_Interface $b
		) {
			return strcmp( $a->getName(), $b->getName() );
		} );
		
		return $bases;
	}
	
	public static function getBase( string $id ): ?MVC_Base_Interface
	{
		return MVC::getBase( $id );
	}
	
	public static function getCurrentBaseId(): string|false
	{
		return static::getCurrentBase()?->getId()??false;
	}

	public static function getCurrentBase(): ?MVC_Base_Interface
	{
		if( static::$current_base === null ) {
			$id = Http_Request::GET()->getString( 'base' );
			
			static::$current_base = false;
			
			if(
				$id &&
				($base = MVC::getBase( $id ))
			) {
				static::$current_base = $base;
			}
		}
		
		return static::$current_base?:null;
	}
	
	
	public static function baseExists( string $base_id ): bool
	{
		
		foreach( MVC::getBases() as $base ) {
			if( $base->getId() == $base_id ) {
				return true;
			}
		}
		
		return false;
	}
	
	public static function saveBase() : bool
	{
		if(!static::getCurrentBase()) {
			return false;
		}
		
		$base = static::getCurrentBase();
		$ok = true;
		try {
			$base->saveDataFile();
		} catch( Throwable $e ) {
			$ok = false;
			JetStudio::handleError( $e );
		}
		
		return $ok;
	}
	
}