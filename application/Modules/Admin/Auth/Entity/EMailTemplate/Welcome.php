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

class EMailTemplate_Welcome extends EMail_Template {
	
	protected string $username = '';
	protected string $users_name = '';
	protected string $password = '';
	protected string $users_email_address = '';
	
	public function getInternalName(): string
	{
		return 'Admin panel user - welcome e-mail';
	}
	
	public function getInternalDescription(): string
	{
		return '';
	}
	
	
	public function getDefaultSubject( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => 'Registrační údaje administrátora',
			default => 'Admin panel user registration details',
		};
	}
	
	public function getDefaultBodyTxt( Locale $locale ): string
	{
		return match($locale->getLanguage()) {
			'cs' => "Vítejte v systému!

Zde jsou vaše přihlašovací údaje:

Uživatelské jméno: %username%

Vaše jméno: %name%

Váš e-mail: %email%


Po přihlášení si prosím změňte heslo

Přejeme příjemný den",
			default => "Welcome to the system!

This is your user account details:

Username: %username%

Your name: %name%

Your e-mail: %email%


Please change your password after sign in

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
		<td>Vaše jméno:</td>
		<td>%name%</td>
	</tr>
	<tr>
		<td>Váš e-mail:</td>
		<td>%email%</td>
	</tr>
	<tr>
		<td>Heslo:</td>
		<td>%password%</td>
	</tr>
</table>

<p>Po přihlášení si prosím změňte heslo</p>
<p>Přejeme příjemný den</p>",
			default => "<h1>Welcome to the system!</h1>

<p>This is your user account details:</p>

<table>
	<tr>
		<td>Username:</td>
		<td>%username%</td>
	</tr>
	<tr>
		<td>Your name:</td>
		<td>%name%</td>
	</tr>
	<tr>
		<td>Your e-mail:</td>
		<td>%email%</td>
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
		$this->addProperty('name', 'First name and surname')->setPropertyValueCreator( function() {
			return $this->users_name;
		} );
		$this->addProperty('email', 'E-mail address of the new user')->setPropertyValueCreator( function() {
			return $this->users_email_address;
		} );
		$this->addProperty('password', 'Password')->setPropertyValueCreator( function() {
			return $this->password;
		} );
	}
	
	public function initTest( Locale $locale, string $specification = '' ): void
	{
		$this->username = 'testuser';
		$this->users_name = 'Karel Havlíček Borovský';
		$this->users_email_address = 'testemail@null.null';
		$this->password = 'sfghnjqaw$%|52TEST';
	}
	
	public function setUser( Administrator $user, string $password ) : void
	{
		$this->username = $user->getUsername();
		$this->users_name = $user->getFirstName().' '.$user->getSurname();
		$this->users_email_address = $user->getEmail();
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
	
	public function getUsersName(): string
	{
		return $this->users_name;
	}
	
	public function setUsersName( string $users_name ): void
	{
		$this->users_name = $users_name;
	}
	
	public function getUsersEmailAddress(): string
	{
		return $this->users_email_address;
	}
	
	public function setUsersEmailAddress( string $users_email_address ): void
	{
		$this->users_email_address = $users_email_address;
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