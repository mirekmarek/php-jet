<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\Auth\Login;


use Jet\Auth;
use Jet\Auth_User_Interface;
use Jet\Factory_MVC;
use Jet\Form;
use Jet\Form_Field;
use Jet\Form_Field_Input;
use Jet\Form_Field_Password;


use Jet\MVC;
use Jet\Tr;
use JetApplication\Application_Service_Admin_Auth_Controller;
use JetApplication\Application_Service_Admin_Auth_LoginModule;
use JetApplicationModule\Admin\Auth\Entity\Administrator;


/**
 *
 */
class Main extends Application_Service_Admin_Auth_LoginModule
{
	
	public function handleLogin( Application_Service_Admin_Auth_Controller $auth_controller ): void
	{
		$page = MVC::getPage();
		
		
		$action = 'login';
		
		/**
		 * @var Administrator|false $user
		 */
		$user = $auth_controller->getCurrentUser();
		
		if( $user ) {
			if( $user->isBlocked() ) {
				$action = 'is_blocked';
			} elseif( !$user->getPasswordIsValid() ) {
				$action = 'must_change_password';
			}
		}
		
		
		
		$page_content = [];
		$page_content_item = Factory_MVC::getPageContentInstance();
		
		$page_content_item->setModuleName( $this->getModuleManifest()->getName() );
		$page_content_item->setControllerAction( $action );
		
		
		$page_content[] = $page_content_item;
		
		$page->setContent( $page_content );
		
		
		$page->setLayoutScriptName( 'login' );
		
		echo $page->render();
	}

	/**
	 *
	 * @return Form
	 */
	public function getLoginForm() : Form
	{
		$username_field = new Form_Field_Input( 'username', 'Username: ' );
		$username_field->setErrorMessages(
			[
				Form_Field::ERROR_CODE_EMPTY => 'Please enter username',
			]
		);
		$username_field->setPlaceholder('username');
		
		$password_field = new Form_Field_Password( 'password', 'Password:' );
		$password_field->setErrorMessages(
			[
				Form_Field::ERROR_CODE_EMPTY => 'Please enter password',
			]
		);
		$password_field->setPlaceholder('password');

		$form = new Form(
			'login', [
				$username_field,
				$password_field,
			]
		);
		$form->enableCSRFProtection();

		$form->getField( 'username' )->setIsRequired( true );
		/**
		 * @var Form_Field_Password $password
		 */
		$password = $form->getField( 'password' );
		$password->setIsRequired( true );

		return $form;
	}

	/**
	 * @return Form
	 */
	public function getChangePasswordForm() : Form
	{
		$current_password = new Form_Field_Password( 'current_password', 'Current password' );
		$current_password->setIsRequired( true );
		$current_password->setErrorMessages(
			[
				Form_Field::ERROR_CODE_EMPTY => 'Please enter new password',
				'current_password_not_match' => 'Current password do not match',
			]
		);
		
		$current_password->setValidator( function( Form_Field_Password $field ) : bool {
			$user = Auth::getCurrentUser();
			/** @var Auth_User_Interface $user */
			if(!$user->verifyPassword($field->getValue())) {
				
				$field->setError('current_password_not_match');
				return false;
				
			}
			
			return true;
		} );
		

		$new_password = new Form_Field_Password( 'password', 'New password' );
		$new_password->setIsRequired( true );
		$new_password->setErrorMessages(
			[
				Form_Field::ERROR_CODE_EMPTY         => 'Please enter new password',
				Form_Field::ERROR_CODE_WEAK_PASSWORD => 'Password is not strong enough',
			]
		);

		$new_password->setValidator( function( Form_Field_Password $field ) : bool {
			if(!Administrator::verifyPasswordStrength($field->getValue())) {
				$field->setError( Form_Field::ERROR_CODE_WEAK_PASSWORD);
				return false;
			}

			return true;
		} );


		$new_password_check = $new_password->generateCheckField(
			field_name: 'password_check',
			field_label: 'Confirm new password',
			error_message_empty: 'Please confirm new password',
			error_message_not_match: 'Password confirmation do not match'
		);


		return new Form(
			'change_password', [
				$current_password,
				$new_password,
				$new_password_check,
			]
		);
	}

	/**
	 * @return Form
	 */
	public function getMustChangePasswordForm() : Form
	{
		$password = new Form_Field_Password( 'password', 'New password: ' );
		$password->setIsRequired( true );
		$password->setErrorMessages(
			[
				Form_Field::ERROR_CODE_EMPTY         => 'Please enter new password',
				Form_Field::ERROR_CODE_WEAK_PASSWORD => 'Password is not strong enough',
				'current_password_used'              => 'Please enter <strong>new</strong> password',
			]
		);

		$password->setValidator( function( Form_Field_Password $field ) : bool {
			if(!Administrator::verifyPasswordStrength($field->getValue())) {
				$field->setError( Form_Field::ERROR_CODE_WEAK_PASSWORD);
				return false;
			}

			$user = Auth::getCurrentUser();
			/** @var Auth_User_Interface $user */
			if($user->verifyPassword($field->getValue())) {
				$field->setError('current_password_used');
				return false;
			}

			return true;
		} );


		$password_check = $password->generateCheckField(
			field_name: 'password_check',
			field_label: 'Confirm new password',
			error_message_empty: 'Please confirm new password',
			error_message_not_match: 'Password confirmation do not match'
		);


		return new Form(
			'change_password', [
				$password,
				$password_check
			]
		);
	}
	
	public function renderCurrentUserBar(): string
	{
		return Tr::setCurrentDictionaryTemporary(
			dictionary: $this->module_manifest->getName(),
			action: function() {
				$view = Factory_MVC::getViewInstance( $this->getViewsDir() );
				return $view->render('current-user-bar');
			}
		);
	}
}