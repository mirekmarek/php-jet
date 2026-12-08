<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

interface EMail_Template_Layout_Interface {
	
	public function getLayoutHTML() : string;
	public function setLayoutHTML( string $html ) : void;
	
	public function getLayoutTxt() : string;
	public function setLayoutTxt( string $text ) : void;
	
}