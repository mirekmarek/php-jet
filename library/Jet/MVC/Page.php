<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

class MVC_Page extends BaseObject implements MVC_Page_Interface, Form_Definition_Interface
{
	use Form_Definition_Trait;
	
	
	use MVC_Page_Trait_Main;
	use MVC_Page_Trait_Initialization;
	use MVC_Page_Trait_Tree;
	use MVC_Page_Trait_URL;
	use MVC_Page_Trait_Auth;
	use MVC_Page_Trait_Layout;
	use MVC_Page_Trait_MetaTags;
	use MVC_Page_Trait_HttpHeaders;
	use MVC_Page_Trait_Parameters;
	use MVC_Page_Trait_Content;
	use MVC_Page_Trait_Cache;
	use MVC_Page_Trait_Handlers;
	use MVC_Page_Trait_Save;
	
	protected ?Form $__properties_edit_form = null;
	
	public function getPropertiesEditForm() : Form
	{
		if(!$this->__properties_edit_form) {
			$this->__properties_edit_form = $this->createForm('page_properties_edit_form');
			if($this->getId()==MVC::HOMEPAGE_ID) {
				$this->__properties_edit_form->removeField('relative_path_fragment');
			}
		}
		
		return $this->__properties_edit_form;
	}
	
	public function catchPropertiesEditForm() : bool
	{
		$form = $this->getPropertiesEditForm();
		
		return $form->catch();
	}
	
	protected ?Form $__static_output_edit_form = null;
	
	public function getStaticOutputEditForm() : Form
	{
		if(!$this->__static_output_edit_form) {
			$output_field = new Form_Field_WYSIWYG( 'output', 'Static page content:' );
			$output_field->setDefaultValue( $this->getStaticOutput() );
			$output_field->setFieldValueCatcher( function( $value ) {
				$this->setStaticOutput( $value );
			} );
			
			$this->__static_output_edit_form = new Form(
				'page_static_output_edit_form',
				[
					$output_field
				]
			);
			
		}
		
		return $this->__static_output_edit_form;
	}
	
	public function catchStaticOutputEditForm() : bool
	{
		$form = $this->getStaticOutputEditForm();
		
		return $form->catch();
	}
	
	protected ?Form $__callback_edit_form = null;
	
	public function getCallbackEditForm() : Form
	{
		if(!$this->__callback_edit_form) {
			$output_callback = new Form_Field_Callable( 'output_callback', 'Output callback:' );
			$output_callback->setMethodArguments( 'Jet\MVC_Page $page' );
			$output_callback->setMethodReturnType( 'string' );
			$output_callback->setDefaultValue( $this->getOutputGeneratorCallback() );
			$output_callback->setErrorMessages( [
				Form_Field::ERROR_CODE_EMPTY => 'Please enter callback',
				Form_Field_Callable::ERROR_CODE_NOT_CALLABLE => 'Callback is not callable'
			] );
			$output_callback->setIsRequired(true);
			$output_callback->setFieldValueCatcher( function($value) {
				$this->setOutputGeneratorCallback( $value );
			} );
			
			$this->__callback_edit_form = new Form(
				'page_callback_edit_form',
				[
					$output_callback
				]
			);
			
		}
		
		return $this->__callback_edit_form;
	}
	
	public function catchCallbackEditForm() : bool
	{
		$form = $this->getCallbackEditForm();
		
		return $form->catch();
	}
	
	public function create( MVC_Page_Interface $parent,
						string $id,
						string $name,
						string $relative_path_fragment,
					): void
	{
		
		
		$this->setBase( $parent->getBase() );
		$this->setLocale( $parent->getLocale() );
		
		$this->setId( $id );
		$this->setName( $name );
		$this->setTitle( $name );
		

		$this->setParentId( $parent->getId() );
		
		$this->setRelativePathFragment( $relative_path_fragment );
		$this->setDataFilePath( $parent->getDataDirPath().rawurldecode( $this->getRelativePathFragment() ).'/'.SysConf_Jet_MVC::getPageDataFileName() );
		
		$this->setLayoutScriptName( $parent->getLayoutScriptName() );
		
	}

	public function delete() : void
	{
		IO_Dir::remove( $this->getDataDirPath() );
	}
	
}