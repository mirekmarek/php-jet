<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


/**
 *
 */
abstract class DataListing_ElementBase_WithView extends DataListing_ElementBase
{
	protected ?MVC_View $view = null;
	protected ?string $view_dir = null;
	protected string $view_relative_dir;
	
	public function getViewRelativeDir(): string
	{
		return $this->view_relative_dir;
	}
	
	public function setViewRelativeDir( string $view_relative_dir ): void
	{
		$this->view_relative_dir = $view_relative_dir;
	}
	
	abstract protected function getListingView() : ?MVC_View;
	
	protected function getViewDir() : string
	{
		if(!$this->view_dir) {
			if( $this->getContextModule() ) {
				$this->view_dir = $this->getContextModule()->getViewsDir().$this->view_relative_dir;
			} else {
				/** @phpstan-ignore argument.type */
				$this->view_dir = dirname( Autoloader::getScriptPath( static::class ), 3 ).'/views/'.$this->view_relative_dir;
			}
		}
		
		return $this->view_dir;
	}
	
	public function setView( ?MVC_View $view ): void
	{
		$this->view = $view;
	}
	
	protected function getView() : MVC_View
	{
		if(!$this->view) {
			if($this->getListingView()) {
				$this->view = $this->getListingView();
			} else {
				$this->view = Factory_MVC::getViewInstance( $this->getViewDir() );
			}
			
		}
		
		$this->view->setVar('listing', $this->listing );
		
		return $this->view;
	}

}