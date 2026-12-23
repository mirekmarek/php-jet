<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


trait MVC_Page_Trait_Layout
{
	
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Layout script name:',
	)]
	protected string $layout_script_name = '';

	public function getLayoutScriptName(): string
	{

		if(
			!$this->layout_script_name &&
			$this->getParent()
		) {
			return $this->getParent()->getLayoutScriptName();
		}

		return $this->layout_script_name;
	}
	
	public function setLayoutScriptName( string $layout_script_name ): void
	{
		$this->layout_script_name = $layout_script_name;
	}

	public function getLayoutsPath(): string
	{
		return $this->getBase()->getLayoutsPath();
	}

	public function initializeLayout(): void
	{
		MVC_Layout::setCurrentLayout(
			Factory_MVC::getLayoutInstance(
				$this->getLayoutsPath(),
				$this->getLayoutScriptName()
			)
		);

	}

}