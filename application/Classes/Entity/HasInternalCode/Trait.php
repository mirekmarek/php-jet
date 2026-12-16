<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\Form_Definition;
use Jet\Form_Field;
use Jet\Validator;

trait Entity_HasInternalCode_Trait
{
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255,
		is_key: true
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Internal code:',
		is_required: true,
		creator: ['this', 'internalCodeFieldCreator'],
		error_messages: [
		]
	)]
	protected string $internal_code = '';
	
	public function internalCodeFieldCreator( Form_Field $field ) : Form_Field
	{
		if($this->getIsSaved()) {
			$field->setIsReadonly( true );
			return $field;
		}
		
		$field->setErrorMessages([
			Form_Field::ERROR_CODE_EMPTY => 'Please enter internal code',
			'is_not_unique' => 'This code has already been used.',
		]);
		
		
		$field->setValidator( new class(static::class) extends Validator {
			protected string|DataModel $entity_class;
			
			public function __construct( string|DataModel $entity_class )
			{
				$this->entity_class = $entity_class;
			}
			
			public function validate_value( mixed $value ): bool
			{
				$exists = $this->entity_class::dataFetchCol(
					select: ['id'],
					where: ['internal_code'=>$value]
				);
				if(!$exists) {
					return true;
				}
				
				$this->setError('is_not_unique');
				
				return false;
			}
			
			public function getErrorCodeScope(): array
			{
				return [
					Form_Field::ERROR_CODE_EMPTY,
					'is_not_unique'
				];
			}
		});
		
		return $field;
	}
	
	
	public function getInternalCode(): string
	{
		return $this->internal_code;
	}
	
	public function setInternalCode( string $internal_code ): void
	{
		$this->internal_code = $internal_code;
	}
	
}