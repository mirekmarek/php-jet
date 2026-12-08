<?php
/**
 *
 * @copyright 
 * @license  
 * @author  
 */
namespace JetApplicationModule\Web\Auth\PasswordReset;

use Jet\Application_Module;
use Jet\Auth;
use Jet\EMail_Template_Provider;
use Jet\Http_Headers;
use Jet\Logger;
use JetApplication\Application_Web;
use JetApplication\Application_Web_Pages;
use JetApplicationModule\Web\Auth\Entity\Visitor;

/**
 *
 */
class Main extends Application_Module implements EMail_Template_Provider
{
	
	public function generateKey( Visitor $user ) : string
	{
		return sha1($user->getId().':'.$user->getEmail().':@@#%$sw4$');
	}
	
	public function generateToken( Visitor $user ) : void
	{
		$token = PasswordResetToken::generate( $user );
		
		Logger::info(
			event: 'user_password_reset_started',
			event_message: 'User ' . $user->getUsername() . ' (id:' . $user->getId() . ') password reset started',
			context_object_id: $user->getId(),
			context_object_name: $user->getUsername()
		);
		
		$email_template = new EMailTemplate_Request();
		$email_template->setCode( $token->getCode() );
		
		$email_template->sendEmail(
			to: $user->getEmail(),
			locale: $user->getLocale()
		);
		
		Http_Headers::reload(set_GET_params: ['validate'=>$user->getId(), 'key'=>$this->generateKey($user)]);
		
	}
	
	public function passwordReset( Visitor $user, PasswordResetToken $token, string $new_password) : void
	{
		$token->used();
		$user->setPassword( $new_password );
		
		Logger::info(
			event: 'user_password_reset_done',
			event_message: 'User ' . $user->getUsername() . ' (id:' . $user->getId() . ') password reset done',
			context_object_id: $user->getId(),
			context_object_name: $user->getUsername()
		);
		
		$email_template = new EMailTemplate_Done();
		
		$email_template->sendEmail(
			to: $user->getEmail(),
			locale: $user->getLocale()
		);
		
		
		Auth::loginUser( $user );
		
		$page = Application_Web_Pages::secretArea();
		if(!$page) {
			$page = Application_Web::getBase()->getHomepage();
		}
		
		Http_Headers::movedTemporary( $page->getURL() );
		
	}
	
	public function getEMailTemplates(): array
	{
		return [
		    new EMailTemplate_Request(),
		    new EMailTemplate_Done()
		];
	}
}