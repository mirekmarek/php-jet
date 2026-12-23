<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetStudioModule\Pages;

use Jet\Application_Modules;
use Jet\Factory_MVC;
use Jet\Form;
use Jet\Form_Field;
use Jet\Form_Field_Input;
use Jet\MVC_Page_Interface;

class Page
{
	
	protected static ?Form $__create_form = null;


	public static function getCreateForm(): Form
	{
		if( !static::$__create_form ) {

			$name_field = new Form_Field_Input( 'name', 'Name:' );
			$name_field->setIsRequired( true );
			$name_field->setErrorMessages( [
			] );

			$id_field = new Form_Field_Input( 'id', 'Identifier:' );
			$id_field->setIsRequired( true );
			$id_field->setErrorMessages( [
				Form_Field::ERROR_CODE_EMPTY          => 'Please enter page identifier',
				Form_Field::ERROR_CODE_INVALID_FORMAT => 'Invalid page identifier format',
				'page_id_is_not_unique'                     => 'Page with the identifier already exists',
			] );
			$id_field->setValidator( function( Form_Field $field ) {
				$id = $field->getValue();

				if( !$id ) {
					$field->setError( Form_Field::ERROR_CODE_EMPTY );
					return false;
				}

				if(
					!preg_match( '/^[a-zA-Z0-9\-]{2,}$/i', $id ) ||
					str_contains( $id, '--' )
				) {
					$field->setError( Form_Field::ERROR_CODE_INVALID_FORMAT );

					return false;
				}

				if( Main::exists( $id ) ) {
					$field->setError( 'page_id_is_not_unique' );
					return false;
				}

				return true;

			} );
			
			
			$relative_path_fragment_field = new Form_Field_Input( 'relative_path_fragment', 'URL:' );
			$relative_path_fragment_field->setIsRequired( true );
			$relative_path_fragment_field->setErrorMessages( [
				Form_Field::ERROR_CODE_EMPTY => 'Please enter URL part',
				'uri_is_not_unique' => 'URL conflicts with page <b>%page%</b>',
			] );
			$relative_path_fragment_field->setValidator( function( Form_Field $field ) {
				return Factory_MVC::getPageInstance()::validateURLPathFragment( $field, Main::getCurrentPage() );
			} );
			

			$form = new Form(
				'page_create_form',
				[
					$name_field,
					$id_field,
					$relative_path_fragment_field
				]
			);

			$form->setAction( Main::getActionUrl( 'add' ) );

			static::$__create_form = $form;
		}

		return static::$__create_form;
	}


	public static function catchCreateForm(): bool|MVC_Page_Interface
	{
		$form = static::getCreateForm();
		if(
			!$form->catchInput() ||
			!$form->validate()
		) {
			return false;
		}
		
		
		$page = Factory_MVC::getPageInstance();
		
		$page->create(
			Main::getCurrentPage(),
			$form->field( 'id' )->getValue(),
			$form->field( 'name' )->getValue(),
			$form->field( 'relative_path_fragment' )->getValue()
		);
		
		return $page;
	}
	
	
	
	
	public static function getModuleControllerActions( string $module_name, string $controller ): array
	{
		if( !Application_Modules::moduleExists( $module_name ) ) {
			return [];
		}
		
		return Application_Modules::moduleInstance( $module_name )->getListOfControllerActions( $controller );
	}
	
	public static function getModuleControllers( string $module_name ): array
	{
		if( !Application_Modules::moduleExists( $module_name ) ) {
			return [];
		}
		
		return Application_Modules::moduleInstance( $module_name )->getListOfControllers();
	}
	
}