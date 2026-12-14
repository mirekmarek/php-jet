<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;


interface Entity_HasInternalParams_Interface
{
	public function setInternalName( string $value ) : void;
	public function getInternalName() : string;
	public function setInternalDescription( string $value ) : void;
	public function getInternalDescription() : string;
	
}