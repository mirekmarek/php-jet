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
use Jet\Locale;

class Admin_Form_Field_WYSIWYG extends Form_Field_WYSIWYG
{
	public const TYPE = Form_Field::TYPE_WYSIWYG;
	
	protected Entity_Interface $context_object;
	protected string $context_specification = '';
	protected ?Locale $context_locale;
	
	public function setContext(
		?Locale $contect_locale,
		Entity_Interface $context_object,
		string $context_specification=''
	) : void
	{
		$this->context_locale = $contect_locale;
		$this->context_object = $context_object;
		$this->context_specification = $context_specification;
		
	}
	
	public function getContextObject(): Entity_Interface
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
	
	public function getContextLocale() : ?Locale
	{
		return $this->context_locale;
	}
	
	
	public static function register() : void
	{
		Factory_Form::setFieldClassName(
			static::TYPE,
			static::class
		);
	}
	
}