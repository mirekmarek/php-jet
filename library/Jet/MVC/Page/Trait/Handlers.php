<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

trait MVC_Page_Trait_Handlers
{

	public function resolve(): bool
	{
		if($this->getContentType()!=static::CONTENT_TYPE_SET_OF_CONTENT) {
			return true;
		}
		
		foreach( $this->getContent() as $content ) {
			if($content->getContentType()!=MVC_Page_Content::TYPE_MODULE) {
				continue;
			}

			$controller = $content->getControllerInstance();
			if( !$controller ) {
				continue;
			}

			$profiler_block = 'Resolve controller ' . $content->getModuleName() . ':' . $content->getControllerName();
			Debug_Profiler::blockStart( $profiler_block );
			
			$action = Tr::setCurrentDictionaryTemporary(
				dictionary: $controller->getModule()->getModuleManifest()->getName(),
				action: function() use ( $controller ) {
					return $controller->resolve();
				}
			);

			if( $action ) {
				if( $action !== true ) {
					$controller->getContent()->setControllerAction( $action );
				}
			} else {
				$content->skipDispatch();
			}
			Debug_Profiler::blockEnd( $profiler_block );
		}

		return true;
	}

	public function handleHttpHeaders(): void
	{
		Http_Headers::response(
			code: Http_Headers::CODE_200_OK,
			headers: $this->getHttpHeaders()
		);
	}

	public function render(): string
	{
		switch($this->getContentType()) {
			case static::CONTENT_TYPE_STATIC:
				return $this->getStaticOutput();
			case static::CONTENT_TYPE_CALLBACK:
				if( ($callback = $this->getOutputGeneratorCallback()) ) {
					/** @var callable $callback */
					/** @phpstan-ignore varTag.nativeType */
					return $callback( $this );
				}
				return '';

			case static::CONTENT_TYPE_SET_OF_CONTENT:
				$this->initializeLayout();
				
				Debug_Profiler::blockStart( 'Content dispatch' );
				
				foreach( $this->getContent() as $content ) {
					$content->dispatch();
				}
				
				$output = MVC_Layout::getCurrentLayout()->render();
				
				Debug_Profiler::blockEnd( 'Content dispatch' );
				
				return $output;

		}
		
		return '';
	}


}