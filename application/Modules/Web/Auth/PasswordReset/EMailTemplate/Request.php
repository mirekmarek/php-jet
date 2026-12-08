<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Web\Auth\PasswordReset;

use Jet\EMail_Template;
use Jet\Locale;
use Jet\Tr;
use JetApplication\Application_Web;

class EMailTemplate_Request extends EMail_Template {
	
	protected string $code = '';
	
	public function getInternalName(): string
	{
		return 'Web user password reset - reset token e-mail';
	}
	
	public function getInternalDescription(): string
	{
		return '';
	}
	
	
	public function getDefaultBodyTxt( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => "Požadavek na resetování hesla uživatele\n\nByla podána žádost o resetování hesla. Pokud jste o reset hesla nepožádali, okamžitě nás kontaktujte.\n\nV opačném případě zadejte kód %code% do formuláře na webu a postupujte podle pokynů.",
			default => "User password reset request\n\nA request to reset your password has been made. If you have not requested a password reset, please contact us immediately.\n\nOtherwise, enter the code %code% into the form on the website and follow the instructions.",
		};
	}
	
	public function getDefaultSubject( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => 'Požadavek na resetování hesla',
			default => 'Password reset request',
		};
	}
	
	public function getDefaultBodyHTML( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => "<h1>Požadavek na resetování hesla uživatele</h1>\n\n<p>Byla podána žádost o resetování hesla. <b>Pokud jste o reset hesla nepožádali, okamžitě nás kontaktujte.</b></p>\n\n<p>V opačném případě <b>zadejte kód</b> <b style=\"font-size: 20px;letter-spacing: 5px;border: 1px solid black;padding: 10px;\">%code%</b> do formuláře na webu a postupujte podle pokynů.</ p>",
			default => "<h1>User password reset request</h1>\n\n<p>A request to reset your password has been made. <b>If you have not requested a password reset, please contact us immediately.</b></p>\n\n<p>Otherwise, <b>enter the code</b> <b style=\"font-size: 20px;letter-spacing: 5px;border: 1px solid black;padding: 10px;\">%code%</b> into the form on the website and follow the instructions.</ p>",
		};
	}
	
	/**
	 * @return array<string,Locale>
	 */
	public function getDefaultLocales(): array
	{
		/** @phpstan-ignore return.type */
		return Application_Web::getBase()->getLocales( get_as_string: false );
	}
	
	protected function initParams(): void
	{
		$this->addProperty( 'code', Tr::_('Password reset code') )->setPropertyValueCreator(function() {
			return $this->code;
		});
	}
	
	public function initTest( Locale $locale, string $specification = '' ): void
	{
		$this->code = 'EXAMPLECODE';
	}
	
	
	public function getCode(): string
	{
		return $this->code;
	}
	
	public function setCode( string $code ): void
	{
		$this->code = $code;
	}
	
}