<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

interface Entity_HasURL_Interface
{
	public function getURL(): string;
	
	public function getURIFragment(): string;
	
	public static function getURIFragmentSuffix(): string;
	public static function getURIFragmentRemoveAccents(): bool;
	public static function getURIFragmentMaxLength(): int;
	
	public function generateUrlFragmentExistsChecker( string $URI_fragment ) : bool;
	
	public function generateUrlFragment( string $URI_fragment ): string;
}