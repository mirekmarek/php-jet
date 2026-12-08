<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

interface EMail_Template_Text_Interface {

	public function getLocale() : Locale;
	public function setLocale( Locale $locale ) : void;
	
	public function getIsActive() : bool;
	public function setIsActive( bool $state ) : void;

	public function getSenderEmail() : string;
	public function setSenderEmail( string $sender_email ) : void;
	
	public function getSenderName() : string;
	public function setSenderName( string $sender_name ) : void;
	
	public function getSubject() : string;
	public function setSubject( string $subject ) : void;
	
	public function getBodyHTML() : string;
	public function setBodyHTML( string $html ) : void;
	
	public function getBodyTxt() : string;
	public function setBodyTxt( string $text ) : void;

	public function getLayoutId() : string;
	public function setLayoutId( string $layout_id ) : void;
	
	/**
	 * @return array<EMail_Template_Text_Attachment_Interface>
	 */
	public function getAttachments() : array;
}