<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\ImageGallery\Entity;

/**
 *
 */
class Gallery_Config
{
//TODO: fongigurable ...
	/**
	 *
	 * @var int
	 */
	protected static int $default_max_w = 1920;

	/**
	 *
	 * @var int
	 */
	protected static int $default_max_h = 1080;

	/**
	 * @return int
	 */
	public static function getDefaultMaxH(): int
	{
		return static::$default_max_h;
	}

	/**
	 * @return int
	 */
	public static function getDefaultMaxW(): int
	{
		return static::$default_max_w;
	}


}