<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Form_Field;

interface Entity_HasInternalCode_Interface
{
	
	public function internalCodeFieldCreator( Form_Field $field ) : Form_Field;
	
	
	public function getInternalCode(): string;
	
	public function setInternalCode( string $internal_code ): void;
	
}