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

trait Entity_HasInternalParams_Trait {
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Internal name:',
		is_required: true,
		error_messages: [
		]
	)]
	protected string $internal_name = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 65536
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_TEXTAREA,
		label: 'Internal description:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $internal_description = '';
	
	
	public function setInternalName( string $value ) : void
	{
		$this->internal_name = $value;
	}
	
	public function getInternalName() : string
	{
		return $this->internal_name;
	}
	
	public function setInternalDescription( string $value ) : void
	{
		$this->internal_description = $value;
	}
	
	public function getInternalDescription() : string
	{
		return $this->internal_description;
	}
	
}