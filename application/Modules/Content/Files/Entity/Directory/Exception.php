<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Files\Entity;

use Jet\Exception;

/**
 *
 */
class Directory_Exception extends Exception
{
	public const CODE_FILE_ALREADY_EXIST = 1;
}
