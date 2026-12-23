<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


class Form_Field_MetaTags extends Form_Field
{
	
	protected string $_type = Form_Field::TYPE_META_TAGS;
	protected string $_validator_type = Validator::TYPE_META_TAGS;
	protected string $_input_catcher_type = InputCatcher::TYPE_META_TAGS;

	protected int $new_rows_count = 5;
	
	public function setDefaultValue( mixed $default_value ) : void
	{
		if(!is_array($default_value)) {
			return;
		}
		
		foreach($default_value as $k=>$dv) {
			if($dv instanceof MVC_MetaTag_Interface ) {
				$default_value[$k] = $dv->toArray();
			}
		}
		
		parent::setDefaultValue( $default_value );
	}
	
	public function getNewRowsCount(): int
	{
		return $this->new_rows_count;
	}
	
	public function setNewRowsCount( int $new_rows_count ): void
	{
		$this->new_rows_count = $new_rows_count;
	}

}
