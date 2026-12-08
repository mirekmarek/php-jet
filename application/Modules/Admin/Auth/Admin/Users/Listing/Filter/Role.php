<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\Auth\Admin\Users;

use Jet\Form_Field_Select;
use Jet\Tr;
use JetApplication\Admin_CRUD_Listing_Filter_OptionSelect;
use JetApplicationModule\Admin\Auth\Entity\Role;


class Listing_Filter_Role extends Admin_CRUD_Listing_Filter_OptionSelect {

	public const KEY = 'role';
	
	public function getParamName() : string
	{
		return 'role';
	}
	
	public function getFormFieldLabel() : string
	{
		return 'Role:';
	}
	
	protected function setFieldSelectOptions( Form_Field_Select $field ) : void
	{
		$options = [0 => Tr::_( '- all -' )];

		foreach( Role::getList() as $role ) {
			$options[$role->getId()] = $role->getName();
		}
		$field->setSelectOptions( $options );
	}

	public function generateWhere(): void
	{
		if( $this->selected_value ) {
			$this->listing->addFilterWhere( [
				'users_roles.role_id' => $this->selected_value,
			] );
		}
	}
	
}