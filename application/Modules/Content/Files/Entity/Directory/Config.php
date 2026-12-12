<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Files\Entity;

/**
 *
 */
class Directory_Config
{
	/**
	 * @var array<string>
	 */
	protected static array $allowed_mime_types = [];

	/**
	 * @var ?int
	 */
	protected static ?int $maximal_file_size = null;

	/**
	 * @return array<string>
	 */
	public static function getAllowedMimeTypes(): array
	{
		return static::$allowed_mime_types;
	}

	/**
	 * @return ?int
	 */
	public static function getMaximalFileSize(): ?int
	{
		return static::$maximal_file_size;
	}
}
