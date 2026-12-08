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
use JetApplication\Application_Web;

class EMailTemplate_Done extends EMail_Template {
	public function getInternalName(): string
	{
		return 'Web user password reset - confirmation e-mail';
	}
	
	public function getInternalDescription(): string
	{
		return '';
	}
	
	public function getDefaultBodyTxt( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => "Vaše heslo bylo resetováno\n\nVaše heslo bylo resetováno. Pokud jste o reset hesla nepožádali, okamžitě nás kontaktujte.",
			default => "Your password has been reset\n\nYour password has been reset. If you have not requested a password reset, please contact us immediately.",
		};
	}
	
	public function getDefaultSubject( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => 'Vaše heslo bylo resetováno',
			default => 'Your password has been reset',
		};
	}
	
	public function getDefaultBodyHTML( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => "<h1>Vaše heslo bylo resetováno</h1>\n\n<p>Vaše heslo bylo resetováno. <b>Pokud jste o reset hesla nepožádali, okamžitě nás kontaktujte.</b></p>",
			default => "<h1>Your password has been reset</h1>\n\n<p>Your password has been reset. <b>If you have not requested a password reset, please contact us immediately.</b></p>",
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
	}
	
	public function initTest( Locale $locale, string $specification = '' ): void
	{
	}
	
}