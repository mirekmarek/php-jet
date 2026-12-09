<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Factory_Form;
use Jet\Form_Field_Hidden;

class Admin_Form_Field_ImageSelect extends Form_Field_Hidden
{
	public const TYPE = 'image_select';
	
	protected Admin_CRUD_Entity_Interface $context_object;
	protected string $context_specification = '';
	
	public function setContext(
		Admin_CRUD_Entity_Interface $context_object,
		string $context_specification=''
	) : void
	{
		$this->context_object = $context_object;
		$this->context_specification = $context_specification;
	
	}
	
	public function render() : string
	{
		/** @var Application_Service_Admin_ImageManager $image_manager */
		$image_manager = Application_Service_Admin::ImageManager();

		$res = '';
		$res .= $this->row()->start();
		$res .= $this->label();
		$res .= $this->container()->start();
		$res .= $image_manager->renderSelectImageWidget( $this->context_object, $this->context_specification, $this );
		$res .= $this->container()->end();
		$res .= $this->row()->end();
	
		return $res;
	}
	
	
	public static function register() : void
	{
		Factory_Form::registerNewFieldType(
			static::TYPE,
			static::class
		);
	}

}