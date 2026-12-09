<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Form_Field;
use Jet\Application_Service_MetaInfo;

#[Application_Service_MetaInfo(
	group: Application_Service_Admin::GROUP,
	is_mandatory: false,
	name:  'Image gallery manager',
	description: ''
)]
interface Application_Service_Admin_ImageManager
{
	public function includeSelectImageDialog() : string;
	
	public function renderSelectImageWidget(
		Admin_CRUD_Entity_Interface $context_object,
		string $context_specification,
		Form_Field $form_field
	) : string;
	
}