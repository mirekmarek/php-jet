<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

/**
 * @deprecated
 */
class UI_dialog extends UI_Renderer_Pair
{
	public const SIZE_SMALL = 'small';
	public const SIZE_DEFAULT = 'default';
	public const SIZE_LARGE = 'large';
	public const SIZE_EXTRA_LARGE = 'extra_large';

	/**
	 * @var string
	 */
	protected string $title = '';

	/**
	 * @var string
	 */
	protected string $size = self::SIZE_DEFAULT;

	/**
	 * @var string
	 */
	protected string $view_script_footer = '';


	/**
	 *
	 * @param string $id
	 * @param string $title
	 * @param string $size
	 */
	public function __construct( string $id, string $title, string $size=self::SIZE_DEFAULT )
	{
		$this->id = $id;
		$this->title = $title;
		$this->size = $size;
		$this->view_script_start = SysConf_Jet_UI_DefaultViews::get('dialog', 'start');
		$this->view_script_footer = SysConf_Jet_UI_DefaultViews::get('dialog', 'footer');
		$this->view_script_end = SysConf_Jet_UI_DefaultViews::get('dialog', 'end');
	}



	/**
	 * @return string
	 */
	public function getViewScriptFooter(): string
	{
		return $this->view_script_footer;
	}

	/**
	 * @param string $view_script_footer
	 */
	public function setViewScriptFooter( string $view_script_footer ): void
	{
		$this->view_script_footer = $view_script_footer;
	}

	/**
	 * @return string
	 */
	public function getTitle(): string
	{
		return $this->title;
	}

	/**
	 * @return string
	 */
	public function getSize(): string
	{
		return $this->size;
	}

	/**
	 * @return string
	 */
	public function footer(): string
	{
		return $this->getView()->render( $this->getViewScriptFooter() );
	}

}