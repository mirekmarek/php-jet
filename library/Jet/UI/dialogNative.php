<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

class UI_dialogNative extends UI_Renderer_Pair
{
	
	protected string $title = '';
	protected string $view_script_footer = '';
	
	public function __construct( string $id, string $title )
	{
		$this->id = $id;
		$this->title = $title;
		$this->view_script_start = SysConf_Jet_UI_DefaultViews::get('dialog-native', 'start');
		$this->view_script_footer = SysConf_Jet_UI_DefaultViews::get('dialog-native', 'footer');
		$this->view_script_end = SysConf_Jet_UI_DefaultViews::get('dialog-native', 'end');
	}
	
	public function getViewScriptFooter(): string
	{
		return $this->view_script_footer;
	}

	public function setViewScriptFooter( string $view_script_footer ): void
	{
		$this->view_script_footer = $view_script_footer;
	}

	public function getTitle(): string
	{
		return $this->title;
	}

	public function footer(): string
	{
		return $this->getView()->render( $this->getViewScriptFooter() );
	}
	
}