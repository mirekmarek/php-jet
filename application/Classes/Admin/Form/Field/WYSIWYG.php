<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Factory_Form;
use Jet\Form_Field;
use Jet\Form_Field_WYSIWYG;

class Admin_Form_Field_WYSIWYG extends Form_Field_WYSIWYG
{
	public const TYPE = Form_Field::TYPE_WYSIWYG;
	
	protected Admin_CRUD_Entity_Interface $context_object;
	protected string $context_specification = '';
	
	public function setContext(
		Admin_CRUD_Entity_Interface $context_object,
		string $context_specification=''
	) : void
	{
		$this->context_object = $context_object;
		$this->context_specification = $context_specification;
		
	}
	
	public function getContextObject(): Admin_CRUD_Entity_Interface
	{
		return $this->context_object;
	}
	
	public function getContextObjectClass() : string
	{
		return get_class( $this->context_object );
	}
	
	public function getContextObjectId() : string
	{
		return (string)$this->context_object->getId();
	}
	
	public function getContextSpecification(): string
	{
		return $this->context_specification;
	}
	
	
	
	public static function register() : void
	{
		Factory_Form::setFieldClassName(
			static::TYPE,
			static::class
		);
	}
	
}