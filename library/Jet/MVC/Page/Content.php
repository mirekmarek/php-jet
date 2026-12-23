<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

use RuntimeException;

class MVC_Page_Content extends BaseObject implements MVC_Page_Content_Interface, Form_Definition_Interface
{
	use Form_Definition_Trait;
	
	public const TYPE_STATIC = 'static';
	public const TYPE_CALLBACK = 'callback';
	public const TYPE_CLASS = 'class';
	public const TYPE_MODULE = 'module';
	
	public const DEFAULT_CONTROLLER_ACTION = 'default';
	
	protected string $type = '';
	
	#[Form_Definition(
		type: Form_Field::TYPE_CHECKBOX,
		label: 'Is cacheable'
	)]
	protected bool $is_cacheable = false;

	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Output position:'
	)]
	protected string $output_position = '';
	
	#[Form_Definition(
		type: Form_Field::TYPE_INT,
		label: 'Output position order:'
	)]
	protected int $output_position_order = 0;
	
	
	#[Form_Definition(
		type: Form_Field::TYPE_SELECT,
		label: 'Module name:',
		error_messages: [
			Form_Field::ERROR_CODE_EMPTY         => 'Please select module name',
			Form_Field::ERROR_CODE_INVALID_VALUE => 'Please select module name'
		]
	)]
	protected string $module_name = '';
	
	#[Form_Definition(
		type: Form_Field::TYPE_SELECT,
		label: 'Controller name:',
		error_messages: [
			Form_Field::ERROR_CODE_EMPTY         => 'Please select controller',
			Form_Field::ERROR_CODE_INVALID_VALUE => 'Invalid controller name format'
		]
	)]
	protected string $controller_name = MVC::MAIN_CONTROLLER_NAME;
	
	#[Form_Definition(
		type: Form_Field::TYPE_SELECT,
		label: 'Controller action:',
		error_messages: [
			Form_Field::ERROR_CODE_EMPTY         => 'Please select controller action',
			Form_Field::ERROR_CODE_INVALID_VALUE => 'Please select controller action'
		]
	)]
	protected string|false $controller_action = '';
	
	#[Form_Definition(
		type: Form_Field::TYPE_INT,
		label: 'Custom controller class:',
		error_messages: [
			Form_Field::ERROR_CODE_EMPTY          => 'Please enter controller class',
			Form_Field::ERROR_CODE_INVALID_FORMAT => 'Invalid class name format'
		]
	)]
	protected string $controller_class = '';
	
	#[Form_Definition(
		type: Form_Field::TYPE_WYSIWYG,
		label: 'Static output:'
	)]
	protected string $static_output = '';
	
	/**
	 * @var array<string>|null
	 */
	#[Form_Definition(
		type: Form_Field::TYPE_CALLABLE,
		label: 'Output callback:',
		is_required: true,
		method_arguments: 'Jet\MVC_Page $page, Jet\MVC_Page_Content $content ',
		method_return_type: 'string',
		error_messages: [
			Form_Field::ERROR_CODE_EMPTY => 'Please enter callback',
			Form_Field_Callable::ERROR_CODE_NOT_CALLABLE => 'Callback is not callable'
		]
	)]
	protected ?array $output_generator_callback = null;
	
	
	/**
	 * @var array<string,mixed>
	 */
	#[Form_Definition(
		type: Form_Field::TYPE_ASSOC_ARRAY,
		label: 'Parameters:',
		assoc_char: ' = ',
	)]
	protected array $parameters = [];
	
	
	/**
	 * @deprecated
	 * @var string|callable
	 */
	protected $output = '';
	
	
	protected ?MVC_Page_Interface $__page = null;
	protected bool $_skip_dispatch = false;
	protected Application_Module|false|null $__module_instance = null;
	protected ?MVC_Controller $__controller_instance = null;


	/**
	 * @param MVC_Page_Interface $page
	 * @param array<string,mixed> $data
	 *
	 * @return MVC_Page_Content_Interface
	 */
	public static function _createByData( MVC_Page_Interface $page, array $data ): MVC_Page_Content_Interface
	{
		/**
		 * @var MVC_Page_Content $content ;
		 */
		$content = Factory_MVC::getPageContentInstance();
		$content->setPage( $page );

		$content->setData( $data );

		return $content;
	}
	
	/**
	 * @param array<string,mixed> $data
	 * @return void
	 */
	protected function setData( array $data ): void
	{
		foreach( $data as $key => $val ) {
			$this->{$key} = $val;
		}
	}
	
	public function setContentType( string $type ): void
	{
		$this->type = $type;
	}
	
	public function getContentType(): string
	{
		
		if(!$this->type) {
			$this->type = static::TYPE_MODULE;
			
			if($this->getStaticOutput()) {
				$this->type = static::TYPE_STATIC;
			} else {
				if($this->getOutputGeneratorCallback()) {
					$this->type = static::TYPE_CALLBACK;
				} else {
					if( $this->getControllerClass() ) {
						$this->type = static::TYPE_CLASS;
					}
				}
			}
		}

		
		return $this->type;
	}
	
	
	public function getControllerName(): string
	{
		return $this->controller_name;
	}

	public function setControllerName( string $controller_name ): void
	{
		$this->controller_name = $controller_name;
	}

	public function getControllerClass(): string
	{
		return $this->controller_class;
	}

	public function setControllerClass( string $controller_class ): void
	{
		$this->controller_class = $controller_class;
	}
	
	public function getOutputPosition(): string
	{
		return $this->output_position;
	}
	
	public function setOutputPosition( string $output_position ): void
	{
		$this->output_position = $output_position;
	}

	public function getOutputPositionOrder(): int
	{
		return $this->output_position_order;
	}

	public function setOutputPositionOrder( int $output_position_order ): void
	{
		$this->output_position_order = $output_position_order;
	}

	public function setIsCacheable( bool $state ): void
	{
		$this->is_cacheable = $state;
	}

	public function isCacheable(): bool
	{
		return $this->is_cacheable;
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
	 * @return string|callable
	 */
	public function getOutput(): string|callable
	{
		return $this->output;
	}
	
	/**
	 * @deprecated
	 * @param string|callable $output
	 * @return void
	 */
	public function setOutput( string|callable $output ): void
	{
		$this->output = $output;
	}
	
	public function getPage(): MVC_Page_Interface
	{
		if( !$this->__page ) {
			return MVC::getPage();
		}

		return $this->__page;
	}

	public function setPage( MVC_Page_Interface $page ): void
	{
		$this->__page = $page;
	}
	
	public function getModuleName(): string
	{
		return $this->module_name;
	}

	public function setModuleName( string $module_name ): void
	{
		$this->module_name = $module_name;
	}

	public function getModuleInstance(): Application_Module|false
	{
		if( $this->__module_instance !== null ) {
			return $this->__module_instance;
		}


		$module_name = $this->getModuleName();

		if( !Application_Modules::moduleIsActivated( $module_name ) ) {
			$this->__module_instance = false;

			return false;
		}

		$this->__module_instance = Application_Modules::moduleInstance( $module_name );
		
		return $this->__module_instance;
	}

	public function getControllerAction(): string|false
	{
		if( $this->controller_action === false ) {
			return false;
		}

		return $this->controller_action ? : static::DEFAULT_CONTROLLER_ACTION;
	}
	
	public function setControllerAction( string $controller_action ): void
	{
		$this->controller_action = $controller_action;
	}


	/**
	 * @return array<string,mixed>
	 */
	public function getParameters(): array
	{
		return $this->parameters;
	}

	/**
	 * @param array<string,mixed> $parameters
	 */
	public function setParameters( array $parameters ): void
	{
		$this->parameters = $parameters;
	}
	
	public function getParameter( string $key, mixed $default_value = null ): mixed
	{
		if( !array_key_exists( $key, $this->parameters ) ) {
			return $default_value;
		}

		return $this->parameters[$key];
	}

	public function setParameter( string $key, mixed $value ): void
	{
		$this->parameters[$key] = $value;
	}


	public function parameterExists( string $key ): bool
	{
		return array_key_exists( $key, $this->parameters );
	}
	
	public function getControllerInstance(): MVC_Controller|false
	{
		if( $this->__controller_instance !== null ) {
			return $this->__controller_instance;
		}

		if( !($controller_class_name = $this->getControllerClass()) ) {
			$module_instance = $this->getModuleInstance();
			if( !$module_instance ) {
				return false;
			}

			$controller_suffix = 'Controller_' . $this->getControllerName();

			$controller_class_name = $module_instance->getModuleManifest()->getNamespace() . $controller_suffix;

		}

		/** @phpstan-ignore assign.propertyType */
		$this->__controller_instance = new $controller_class_name( $this );

		return $this->__controller_instance;
	}
	
	public function skipDispatch(): void
	{
		$this->_skip_dispatch = true;
	}

	public function dispatch(): void
	{
		if( $this->_skip_dispatch ) {
			return;
		}
		
		switch($this->getContentType()) {
			case static::TYPE_STATIC:
				MVC_Layout::getCurrentLayout()->addOutputPart(
					$this->getStaticOutput(),
					$this->output_position,
					$this->output_position_order
				);
				break;
			case static::TYPE_CALLBACK:
				$callback = $this->getOutputGeneratorCallback();
				if(is_callable($callback)) {
					$block_name = 'callback';
					Debug_Profiler::blockStart( $block_name );
					
					if( $this->loadOutputCache() ) {
						Debug_Profiler::message( 'Loaded from cache' );
						
						Debug_Profiler::blockEnd( $block_name );
						return;
					}
					
					$output = $callback( $this->getPage(), $this );
					
					MVC_Layout::getCurrentLayout()->addOutputPart(
						$output,
						$this->output_position,
						$this->output_position_order
					);
					
					Debug_Profiler::blockEnd( $block_name );
				}
			
				break;
			case static::TYPE_CLASS:
				$controller_action = $this->getControllerAction();
				
				if( $controller_action!==false ) {
					$block_name = 'Controller '.$this->getControllerClass();
					Debug_Profiler::blockStart( $block_name );
					
					if( $this->loadOutputCache() ) {
						Debug_Profiler::message( 'Loaded from cache' );
						
						Debug_Profiler::blockEnd( $block_name );
						return;
					}
					
					$controller = $this->getControllerInstance();
					/**
					 * @var MVC_Controller $controller
					 */
					$controller->dispatch();
					
					Debug_Profiler::blockEnd( $block_name );
				}
				
				break;
			case static::TYPE_MODULE:
				
				$controller_action = $this->getControllerAction();
				
				if( $controller_action !== false ) {
					$module_name = $this->getModuleName();
					$block_name = 'Module '.$module_name . ' action ' . $controller_action;
					
					Debug_Profiler::blockStart( $block_name );
					
					if( $this->loadOutputCache() ) {
						Debug_Profiler::message( 'Loaded from cache' );
						
						Debug_Profiler::blockEnd( $block_name );
						return;
					}
					
					
					$controller = $this->getControllerInstance();
					
					if( !$controller ) {
						Debug_Profiler::message( 'Module is not installed and/or activated - skipping' );
					} else {
						Debug_Profiler::message( 'Dispatch:' . $this->getPage()->getKey() . '|' . $module_name . ':' . get_class( $controller ) . ':' . $controller_action );
						
						Translator::setCurrentDictionaryTemporary(
							dictionary: $module_name,
							action: function() use ($controller) {
								$controller->dispatch();
							}
						);
					}
					
					Debug_Profiler::blockEnd( $block_name );
				}
				
				break;
		}
		
	}

	public function saveOutputCache( string $output ): void
	{
		if( $this->is_cacheable ) {
			MVC_Cache::saveContentOutput( $this, $output );
		}
	}

	public function loadOutputCache(): bool
	{
		if( !$this->is_cacheable ) {
			return false;
		}

		$output = MVC_Cache::loadContentOutput( $this );
		if( $output === null ) {
			return false;
		}

		$position = $this->getOutputPosition();
		if( !$position ) {
			$position = MVC_Layout::DEFAULT_OUTPUT_POSITION;
		}

		$position_order = $this->getOutputPositionOrder();

		MVC_Layout::getCurrentLayout()->addOutputPart(
			$output,
			$position,
			$position_order
		);

		return true;
	}
	
	public function output( string $output ): void
	{
		$position = $this->getOutputPosition();
		if( !$position ) {
			$position = MVC_Layout::DEFAULT_OUTPUT_POSITION;
		}


		$position_order = $this->getOutputPositionOrder();

		$this->saveOutputCache( $output );

		MVC_Layout::getCurrentLayout()->addOutputPart(
			$output,
			$position,
			$position_order
		);

	}


	/**
	 * @return array<string,mixed>
	 */
	public function toArray(): array
	{
		$data = get_object_vars( $this );
		foreach( $data as $k => $v ) {
			if( $k[0] == '_' ) {
				unset( $data[$k] );
			}
		}
		
		
		$unset = [];
		switch( $this->getContentType() ) {
			case static::TYPE_STATIC:
				$unset = [
					'module_name',
					'controller_name',
					'controller_action',
					'controller_class',
					'output_generator_callback'
				];
				
				$data['static_output'] = $this->getStaticOutput();
				break;
			case static::TYPE_CALLBACK:
				$unset = [
					'module_name',
					'controller_name',
					'controller_action',
					'controller_class',
					'static_output',
				];
				$data['output_generator_callback'] = $this->getOutputGeneratorCallback();
				break;
			case static::TYPE_CLASS:
				$unset = [
					'module_name',
					'controller_name',
					'controller_action',
					
					'static_output',
					'output_generator_callback'
				];
				break;
			case static::TYPE_MODULE:
				$unset = [
					'controller_class',
					'static_output',
					'output_generator_callback'
				];
				break;
		}
		
		unset($data['output']);
		foreach($unset as $k) {
			unset( $data[$k] );
		}
		
		return $data;
	}
	
	protected ?Form $__edit_form = null;
	public function getEditForm() : Form
	{
		if(!$this->__edit_form) {
			$exclude_fields = [];
			
			switch( $this->getContentType() ) {
				case static::TYPE_STATIC:
					$exclude_fields = [
						'module_name',
						'controller_name',
						'controller_action',
						'controller_class',
						
						'output_generator_callback'
					];
					break;
				case static::TYPE_CALLBACK:
					$exclude_fields = [
						'module_name',
						'controller_name',
						'controller_action',
						'controller_class',
						
						'static_output',
					];
					break;
				case static::TYPE_CLASS:
					$exclude_fields = [
						'module_name',
						'controller_name',
						'controller_action',
						
						'static_output',
						'output_generator_callback'
					];
					break;
				case static::TYPE_MODULE:
					$exclude_fields = [
						'controller_class',
						
						'static_output',
						'output_generator_callback'
					];
					break;
			}
			
			
			$form = $this->createForm('content_edit_form', exclude_fields: $exclude_fields );
			
			if($this->getContentType()==static::TYPE_MODULE) {
				/**
				 * @var Form_Field_Select $module_name
				 */
				$module_name = $form->field('module_name');
				
				/**
				 * @var Form_Field_Select $controller_name
				 */
				$controller_name = $form->field('controller_name');
				
				/**
				 * @var Form_Field_Select $controller_action
				 */
				$controller_action = $form->field('controller_action');
				
				$module_list = [];
				foreach(Application_Modules::allModulesList() as $m) {
					$module_list[$m->getName()] = $m->getLabel();
				}
				$module_name->setSelectOptions( $module_list );
				
				
				if(
					$this->getModuleName() &&
					Application_Modules::moduleExists( $this->getModuleName() )
				) {
					$module = Application_Modules::moduleInstance( $this->getModuleName() );
					$controller_name->setSelectOptions( $module->getListOfControllers() );
					

					if($this->getControllerName()) {
						$controller_action->setSelectOptions( $module->getListOfControllerActions( $this->getControllerName() ) );
					}
				}
			}
			
			$this->__edit_form = $form;
		}
		
		return $this->__edit_form;
	}
	
	public function catchEditForm() : bool
	{
		$form = $this->getEditForm();
		
		if($this->getContentType()!=$this::TYPE_MODULE) {
			return $form->catch();
		}
		
		if(!$form->catchInput()) {
			return false;
		}
		
		
		/**
		 * @var Form_Field_Select $module_name
		 */
		$module_name = $form->field('module_name');
		
		/**
		 * @var Form_Field_Select $controller_name
		 */
		$controller_name = $form->field('controller_name');
		
		/**
		 * @var Form_Field_Select $controller_action
		 */
		$controller_action = $form->field('controller_action');
		
		
		if(
			$module_name->getValueRaw() &&
			Application_Modules::moduleExists( $module_name->getValueRaw() )
		) {
			$module = Application_Modules::moduleInstance( $module_name->getValueRaw() );
			$controller_name->setSelectOptions( $module->getListOfControllers() );
			
			if($controller_name->getValueRaw()) {
				$controller_action->setSelectOptions( $module->getListOfControllerActions( $controller_name->getValueRaw() ) );
			}
		}
		
		if(!$form->validate()) {
			return false;
		}
		
		$form->catchFieldValues();
		
		return true;
		
	}
}