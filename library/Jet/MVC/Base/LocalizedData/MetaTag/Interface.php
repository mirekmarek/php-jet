<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

interface MVC_Base_LocalizedData_MetaTag_Interface extends MVC_MetaTag_Interface
{

	/**
	 * @param MVC_Base_LocalizedData_Interface $localized_data
	 * @param array<string,string> $data
	 *
	 * @return static
	 */
	public static function _createByData( MVC_Base_LocalizedData_Interface $localized_data, array $data ): static;

	/**
	 * @return MVC_Base_LocalizedData_Interface
	 */
	public function getLocalizedData(): MVC_Base_LocalizedData_Interface;

	/**
	 * @param MVC_Base_LocalizedData_Interface $localized_data
	 */
	public function setLocalizedData( MVC_Base_LocalizedData_Interface $localized_data ): void;

}