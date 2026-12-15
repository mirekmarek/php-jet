<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;


use Jet\DataModel_Related_1toN;
use Jet\Locale;

interface Entity_IsLocalized_Interface
{
	public function initLocalized() : void;
	
	/**
	 * @return array<string,Locale>
	 */
	public static function getLocales() : array;
	
	
	public function getLocalized( ?Locale $locale = null ): Entity_IsLocalized_Item_Interface;
	
	public static function getLocalizedEntityClassName() : string|Entity_IsLocalized_Item_Interface|DataModel_Related_1toN;
	
	public static function getLocalizedEntityModelNale() : string;
	

}