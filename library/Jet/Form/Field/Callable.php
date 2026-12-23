<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


class Form_Field_Callable extends Form_Field
{
	protected string $_type = Form_Field::TYPE_CALLABLE;
	protected string $_validator_type = Validator::TYPE_CALLABLE;
	protected string $_input_catcher_type = InputCatcher::TYPE_CALLABLE;
	
	public const ERROR_CODE_NOT_CALLABLE = 'not_callable';
	
	protected string $class_context = '';
	
	#[Form_Definition_FieldOption(
		type: Form_Definition_FieldOption::TYPE_STRING,
		label: 'Method arguments description',
		getter: 'getMethodArguments',
		setter: 'setMethodArguments',
	)]
	protected string $method_arguments = '';
	
	#[Form_Definition_FieldOption(
		type: Form_Definition_FieldOption::TYPE_STRING,
		label: 'Method return type description',
		getter: 'getMethodReturnType',
		setter: 'setMethodReturnType',
	)]
	protected string $method_return_type = 'void';
	
	
	public function getRequiredErrorCodes(): array
	{
		$errors = [];
		if($this->getIsRequired()) {
			$errors[] = Form_Field::ERROR_CODE_EMPTY;
		}
		
		$errors[] = static::ERROR_CODE_NOT_CALLABLE;
		
		return $errors;
	}
	
	protected function initValidator( Validator|Validator_Callable $validator ) : void
	{
		parent::initValidator( $validator );
		/** @var Validator_Callable $validator */
		$validator->setClassContext( $this->class_context );
	}
	
	public function getValue_class() : string
	{
		$value = $this->getValue();
		if(!is_array($value) || count($value)!=2 ) {
			return '';
		}
		
		if(
			$this->class_context &&
			$value[0]==$this->class_context
		) {
			return 'self::class';
		}
		
		return $value[0];
	}
	
	public function getValue_method() : string
	{
		$value = $this->getValue();
		if(!is_array($value) || count($value)!=2 ) {
			return '';
		}
		return $value[1];
	}

	public function getClassContext(): string
	{
		return $this->class_context;
	}
	
	public function setClassContext( string $class_context ): void
	{
		$this->class_context = $class_context;
	}
	
	public function getMethodArguments(): string
	{
		return $this->method_arguments;
	}
	
	public function setMethodArguments( string $method_arguments ): void
	{
		$this->method_arguments = $method_arguments;
	}
	
	public function getMethodReturnType(): string
	{
		return $this->method_return_type;
	}
	
	public function setMethodReturnType( string $method_return_type ): void
	{
		$this->method_return_type = $method_return_type;
	}
}
