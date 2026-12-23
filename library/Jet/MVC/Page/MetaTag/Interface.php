<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

/**
 *
 */
interface MVC_Page_MetaTag_Interface extends MVC_MetaTag_Interface
{

	/**
	 * @param MVC_Page_Interface $page
	 * @param array<string,string> $data
	 *
	 * @return static
	 */
	public static function _createByData( MVC_Page_Interface $page, array $data ): static;

	/**
	 * @param MVC_Page_Interface $page
	 */
	public function setPage( MVC_Page_Interface $page ): void;

	/**
	 * @return MVC_Page_Interface
	 */
	public function getPage(): MVC_Page_Interface;
}