<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

interface EMail_Template_Text_Attachment_Interface {
	public function getFilePath() : string;
	public function getFileName() : string;
	public function getFileSize() : int;
	public function getFileMimeType() : string;
}