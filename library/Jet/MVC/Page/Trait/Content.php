<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

use http\Exception\RuntimeException;

trait MVC_Page_Trait_Content
{
	public const CONTENT_TYPE_STATIC = 'static';
	public const CONTENT_TYPE_CALLBACK = 'callback';
	public const CONTENT_TYPE_SET_OF_CONTENT = 'set_of_content';
	
	/**
	 * @deprecated
	 * @var string|callable
	 */
	protected $output;
	
	#[Form_Definition(
		type: Form_Field::TYPE_SELECT,
		label: 'Type of page content:',
		is_required: true,
		select_options_creator: [
			self::class,
			'getPageContentTypes'
		],
		
	)]
	protected string $content_type = '';
	
	protected string $static_output = '';
	
	/**
	 * @var null|array<string>
	 */
	protected ?array $output_generator_callback = null;
	
	/**
	 * @var array<int,MVC_Page_Content_Interface>
	 */
	protected array $content = [];
	
	/**
	 * @return array<string,string>
	 */
	public static function getPageContentTypes() : array
	{
		return [
				static::CONTENT_TYPE_SET_OF_CONTENT => Tr::_('Set of content'),
				static::CONTENT_TYPE_STATIC         => Tr::_('Static content'),
				static::CONTENT_TYPE_CALLBACK       => Tr::_('Callback'),
		];
	}
	
	public function getContentType() : string
	{
		if(!$this->content_type) {
			$this->content_type = static::CONTENT_TYPE_SET_OF_CONTENT;
			if($this->getStaticOutput()) {
				$this->content_type = static::CONTENT_TYPE_STATIC;
			} else {
				if($this->getOutputGeneratorCallback()) {
					$this->content_type = static::CONTENT_TYPE_CALLBACK;
				}
			}
		}
		
		return $this->content_type;
	}
	
	public function setContentType( string $content_type ) : void
	{
		$this->content_type = $content_type;
	}
	
	
	public function getStaticOutput(): string
	{
		if( $this->output && !is_callable($this->output) ) {
			return $this->output;
		}
		
		return $this->static_output;
	}
	
	public function setStaticOutput( string $static_output ): void
	{
		$this->static_output = $static_output;
		$this->output = '';
	}
	
	/**
	 * @return array<string>|null
	 */
	public function getOutputGeneratorCallback(): ?array
	{
		if($this->output_generator_callback) {
			return $this->output_generator_callback;
		}
		
		if($this->output && is_callable( $this->output )) {
			/** @noinspection PhpIncompatibleReturnTypeInspection */
			/** @phpstan-ignore return.type */
			return $this->output;
		}
		
		return null;
	}
	
	/**
	 * @param array<string>|null $output_generator_callback
	 * @return void
	 */
	public function setOutputGeneratorCallback( ?array $output_generator_callback ): void
	{
		if($output_generator_callback && !is_callable($output_generator_callback)) {
			throw new RuntimeException('$output_generator_callback must be callable');
		}
		$this->output_generator_callback = $output_generator_callback;
		$this->output = '';
	}
	

	/**
	 * @deprecated
	 * @param string|callable $output
	 */
	public function setOutput( string|callable $output ): void
	{
		$this->output = $output;
		$this->content = [];
	}

	/**
	 * @deprecated
	 * @return string|callable|null
	 */
	public function getOutput(): string|callable|null
	{
		return $this->output;
	}




	/**
	 *
	 * @return array<int,MVC_Page_Content_Interface>
	 */
	public function getContent(): array
	{
		return $this->content;
	}

	/**
	 * @param array<MVC_Page_Content_Interface> $contents
	 */
	public function setContent( array $contents ): void
	{
		$this->content = [];

		foreach( $contents as $c ) {
			$this->addContent( $c );
		}
	}
	
	public function sortContent(): void
	{
		$i = 0;
		$positions = [];
		
		foreach( $this->content as $content ) {
			
			$position = $content->getOutputPosition();
			
			if( !isset( $positions[$position] ) ) {
				$positions[$position] = [];
			}
			
			$positions[$position][$i] = $content;
			
			$i++;
		}
		
		foreach( $positions as $position => $pd ) {
			uasort(
				$positions[$position],
				function( MVC_Page_Content_Interface $a, MVC_Page_Content_Interface $b ) {
					$a_p = $a->getOutputPositionOrder();
					$b_p = $b->getOutputPositionOrder();
					
					if( $a_p == $b_p ) {
						return 0;
					}
					
					if( $a_p > $b_p ) {
						return 1;
					}
					
					return -1;
				}
			);
			
			$c = 0;
			foreach( $positions[$position] as $content ) {
				/**
				 * @var MVC_Page_Content_Interface $content
				 */
				$c++;
				$content->setOutputPositionOrder( $c );
			}
		}
	}
	
	
	/**
	 * @param MVC_Page_Content_Interface $content
	 */
	public function addContent( MVC_Page_Content_Interface $content ): void
	{
		$this->output = '';

		$content->setPage( $this );

		$this->content[] = $content;
		$this->sortContent();
	}

	/**
	 * @param int $index
	 */
	public function removeContent( int $index ): void
	{
		unset( $this->content[$index] );

		$this->content = array_values( $this->content );
		$this->sortContent();
	}

}