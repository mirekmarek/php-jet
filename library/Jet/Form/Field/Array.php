<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

class Form_Field_Array extends Form_Field
{
	
	protected string $_type = Form_Field::TYPE_ARRAY;
	protected string $_validator_type = Validator::TYPE_ARRAY;
	protected string $_input_catcher_type = InputCatcher::TYPE_ARRAY;

	protected int $new_rows_count = 5;
	
	protected string $prepend_text = '';
	
	protected string $append_text = '';
	
	public function getNewRowsCount(): int
	{
		return $this->new_rows_count;
	}

	public function setNewRowsCount( int $new_rows_count ): void
	{
		$this->new_rows_count = $new_rows_count;
	}
	
	public function getPrependText(): string
	{
		return $this->prepend_text;
	}
	
	public function setPrependText( string $prepend_text ): void
	{
		$this->prepend_text = $prepend_text;
	}

	public function getAppendText(): string
	{
		return $this->append_text;
	}

	public function setAppendText( string $append_text ): void
	{
		$this->append_text = $append_text;
	}

}

