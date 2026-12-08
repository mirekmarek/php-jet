<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\REST\Auth\Entity;

use Jet\EMail_Template;
use Jet\Locale;
use JetApplication\Application_REST;

class EMailTemplate_Welcome extends EMail_Template {
	
	protected string $username = '';
	protected string $password = '';
	
	public function getInternalName(): string
	{
		return 'REST API user - welcome e-mail';
	}
	
	public function getInternalDescription(): string
	{
		return '';
	}
	
	
	public function getDefaultSubject( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => 'Registrační údaje návštěvníka REST API klienta',
			default => 'REST API client details',
		};
	}
	
	public function getDefaultBodyTxt( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => "Vítejte v systému!

Zde jsou vaše přihlašovací údaje:

Uživatelské jméno: %username%

Heslo: %password%

Přejeme příjemný den",
			default => "Welcome to the system!

This is your user account details:

Username: %username%

Password: %password%

We wish you a nice day",
		};
	}
	
	public function getDefaultBodyHTML( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => "<h1>Vítejte v systému!</h1>

<p>Zde jsou vaše přihlašovací údaje:</p>

<table>
	<tr>
		<td>Uživatelské jméno:</td>
		<td>%username%</td>
	</tr>
	<tr>
		<td>Heslo:</td>
		<td>%password%</td>
	</tr>
</table>

<p>Přejeme příjemný den</p>",
			default => "<h1>Welcome to the system!</h1>

<p>This is your user account details:</p>

<table>
	<tr>
		<td>Username:</td>
		<td>%username%</td>
	</tr>
	<tr>
		<td>Password:</td>
		<td>%password%</td>
	</tr>
</table>

<p>We wish you a nice day</p>",
		};
	}
	
	/**
	 * @return array<string,Locale>
	 */
	public function getDefaultLocales(): array
	{
		/** @phpstan-ignore return.type */
		return Application_REST::getBase()->getLocales( get_as_string: false );
	}
	
	protected function initParams(): void
	{
		$this->addProperty('username', 'Username')->setPropertyValueCreator( function() {
			return $this->username;
		} );
		$this->addProperty('password', 'Password')->setPropertyValueCreator( function() {
			return $this->password;
		} );
	}
	
	public function initTest( Locale $locale, string $specification = '' ): void
	{
		$this->username = 'testuser';
		$this->password = 'asFqEWQ%B3$%TEST';
	}
	
	public function setUser( APIUser $user, string $password ) : void
	{
		$this->username = $user->getUsername();
		$this->password = $password;
	}
	
	public function getUsername(): string
	{
		return $this->username;
	}
	
	public function setUsername( string $username ): void
	{
		$this->username = $username;
	}
	
	public function getPassword(): string
	{
		return $this->password;
	}
	
	public function setPassword( string $password ): void
	{
		$this->password = $password;
	}
	
	
}