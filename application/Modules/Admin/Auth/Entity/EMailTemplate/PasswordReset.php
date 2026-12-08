<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\Auth\Entity;

use Jet\EMail_Template;
use Jet\Locale;
use JetApplication\Application_Admin;

class EMailTemplate_PasswordReset extends EMail_Template {
	
	protected string $username = '';
	protected string $password = '';
	
	public function getInternalName(): string
	{
		return 'Admin panel user - password reset';
	}
	
	public function getInternalDescription(): string
	{
		return '';
	}
	
	
	public function getDefaultSubject( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => 'Reset administrátorského hesla',
			default => 'Admin panel user password reset',
		};
	}
	
	public function getDefaultBodyTxt( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => "Vaše administrátorské heslo bylo vyresetováno

Zde jsou vaše přihlašovací údaje:

Uživatelské jméno: %username%

Heslo: %password%


Po přihlášení si prosím změňte heslo

Přejeme příjemný den",
			default => "Your admin panel user password has been reset

This is your user account details:

Username: %username%

Password: %password%


Please change your password after sign in

We wish you a nice day",
		};
	}
	
	public function getDefaultBodyHTML( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => "<h1>Vaše administrátorské heslo bylo vyresetováno</h1>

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

<p>Po přihlášení si prosím změňte heslo</p>

<p>Přejeme příjemný den</p>",
			default => "<h1>Your admin panel user password has been reset</h1>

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

<p>Please change your password after sign in</p>

<p>We wish you a nice day</p>",
		};
	}
	
	/**
	 * @return array<string,Locale>
	 */
	public function getDefaultLocales(): array
	{
		/** @phpstan-ignore return.type */
		return Application_Admin::getBase()->getLocales( get_as_string: false );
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
		$this->password = 'sfghnjqaw$%|52TEST';
	}
	
	public function setUser( Administrator $user, string $password ) : void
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