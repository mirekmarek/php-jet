<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

trait MVC_Page_Trait_Auth
{
	
	#[Form_Definition(
		type: Form_Field::TYPE_CHECKBOX,
		label: 'is secret',
		creator: ['this','isSecretFormFieldCreator']
	)]
	protected bool $is_secret = false;

	public function setIsSecret( bool $is_secret ): void
	{
		if( !$this->isSecretByDefault() ) {
			$this->is_secret = $is_secret;
		}
	}

	public function isSecretByDefault(): bool
	{
		if( $this->getBase()->getIsSecret() ) {
			return true;
		}

		if( ($parent = $this->getParent()) ) {
			if( $parent->getIsSecret() ) {
				return true;
			}
		}

		return false;
	}

	public function getIsSecret(): bool
	{
		if( $this->isSecretByDefault() ) {
			return true;
		}

		return $this->is_secret;
	}
	
	public function authorize(): bool
	{
		if( !$this->getIsSecret() ) {
			return true;
		}

		$router = MVC::getRouter();

		if( !Auth::checkCurrentUser() ) {
			$router->setLoginRequired();
			return false;
		}

		if( !Auth::checkPageAccess( $this ) ) {
			$router->setAccessNotAllowed();

			return false;
		}

		return true;
	}
	
	public function accessAllowed(): bool
	{
		if( !$this->getIsSecret() ) {
			return true;
		}

		return Auth::checkPageAccess( $this );
	}
	
	public function isSecretFormFieldCreator( Form_Field $is_secret_field ) : Form_Field
	{
		if( $this->isSecretByDefault() ) {
			$is_secret_field->setIsReadonly( true );
			$is_secret_field->setDefaultValue( true );
		}
		
		return $is_secret_field;
	}

}