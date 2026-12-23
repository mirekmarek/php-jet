<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


class Form_Field_AssocArray extends Form_Field
{
	
	protected string $_type = Form_Field::TYPE_ASSOC_ARRAY;
	protected string $_validator_type = Validator::TYPE_ASSOC_ARRAY;
	protected string $_input_catcher_type = InputCatcher::TYPE_ASSOC_ARRAY;

	protected int $new_rows_count = 5;
	
	#[Form_Definition_FieldOption(
		type: Form_Definition_FieldOption::TYPE_STRING,
		label: 'Separator between key and value:',
		getter: 'getAssocChar',
		setter: 'setAssocChar',
	)]
	protected string $assoc_char = '=>';
	
	
	public function getNewRowsCount(): int
	{
		return $this->new_rows_count;
	}
	
	public function setNewRowsCount( int $new_rows_count ): void
	{
		$this->new_rows_count = $new_rows_count;
	}
	
	public function getAssocChar(): string
	{
		return $this->assoc_char;
	}
	
	public function setAssocChar( string $assoc_char ): void
	{
		$this->assoc_char = $assoc_char;
	}

}
