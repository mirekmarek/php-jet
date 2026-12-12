<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Files\Entity;

use JetApplication\Admin_CRUD_Entity_Interface;

use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\DataModel_Fetch_Instances;
use Jet\DataModel_Query;
use Jet\DataModel_IDController_UniqueString;

use Jet\Form;
use Jet\Form_Definition;
use Jet\Form_Field;
use Jet\Form_Field_File;
use Jet\Form_Field_Hidden;

use Jet\SysConf_Path;
use Jet\Tr;
use Jet\Data_Tree;
use Jet\IO_Dir;

use Jet\SysConf_URI;
use Jet\Exception;


#[DataModel_Definition(
	name: 'directory',
	database_table_name: 'files_directories',
	id_controller_class: DataModel_IDController_UniqueString::class,
	id_controller_options: [
		'id_property_name' => 'id'
	],
	key: [
		'name' => 'context',
		'property_names' => [
			'context_object_class',
			'context_object_id',
			'context_object_specification'
		],
		'type' => DataModel::KEY_TYPE_INDEX
	],
	relation: [
		'related_to_class_name' => Directory_File::class,
		'join_by_properties' => [
			'id' => 'directory_id'
		],
		'join_type' => DataModel_Query::JOIN_TYPE_LEFT_OUTER_JOIN
	]
)]
class Directory extends DataModel implements Admin_CRUD_Entity_Interface
{
	protected ?Form $_form_add = null;
	protected ?Form $_form_edit = null;
	protected ?Form $_form_file_upload = null;
	protected ?Form $_form_file_delete = null;
	
	protected static ?Data_Tree $_tree = null;

	/**
	 * @var array<string|int,static>
	 */
	protected static array $__directories = [];

	#[DataModel_Definition(
		type: DataModel::TYPE_ID
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_HIDDEN
	)]
	protected string $parent_id = '';

	#[DataModel_Definition(
		type: DataModel::TYPE_ID,
		is_id: true
	)]
	protected string $id = '';
	
	
	#[DataModel_Definition(
		type: DataModel::TYPE_BOOL,
		is_key: true
	)]
	protected bool $is_hidden = false;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	protected string $context_object_class = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	protected string $context_object_id = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	protected string $context_object_specification = '';
	
	
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Internal name:',
		is_required: true,
		error_messages: [
		]
	)]
	protected string $internal_name = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 65536
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_TEXTAREA,
		label: 'Internal description:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $internal_description = '';


	/**
	 * @var array<string,Directory_File>|null
	 * @noinspection PhpDocFieldTypeMismatchInspection
	 */
	protected ?iterable $_files = null;

	/**
	 * @var ?DataModel_Fetch_Instances
	 */
	protected ?DataModel_Fetch_Instances $_children = null;



	/**
	 *
	 * @param string $id
	 *
	 * @return static|null
	 */
	public static function get( string $id ): static|null
	{
		if( !$id ) {
			return null;
		}

		if( !isset( static::$__directories[$id] ) ) {
			$s_id = $id;


			if( !($instance = static::load( $id )) ) {
				return null;
			}
			
			static::$__directories[$s_id] = $instance;

			return $instance;
		}

		return static::$__directories[$id];
	}

	/**
	 *
	 * @return DataModel_Fetch_Instances|static[]
	 * @noinspection PhpDocSignatureInspection
	 */
	public static function getList(): iterable
	{
		return static::fetchInstances();
	}

	/**
	 *
	 * @return DataModel_Fetch_Instances|static[]
	 * @noinspection PhpDocSignatureInspection
	 */
	public static function getRootDirectories(): iterable
	{
		return static::fetchInstances( ['parent_id' => ''] );
	}



	/**
	 * @param string $search
	 *
	 * @return Directory[]
	 */
	public static function search( string $search ): iterable
	{

		$search = '%' . $search . '%';

		return static::fetchInstances(
			[
				'internal_name *' => $search,
				'OR',
				'file.file_name *' => $search
			]
		);

	}

	public static function getTree(): Data_Tree
	{
		if( !static::$_tree ) {
			$data = static::fetchInstances( where: [
				'is_hidden' => false
			] );

			static::$_tree = new Data_Tree();
			static::$_tree->setLabelGetterMethodName( 'getTitle' );
			static::$_tree->getRootNode()->setLabel( Tr::_( 'Directories' ) );
			static::$_tree->setDataSource( $data );
		}


		return static::$_tree;
	}
	
	public function getId(): string
	{
		return $this->id;
	}
	
	/**
	 * @return array<static>
	 */
	public function getChildren(): iterable
	{
		if( $this->_children === null ) {
			$this->_children = static::fetchInstances( ['parent_id' => $this->id] );
		}

		/** @phpstan-ignore return.type */
		return $this->_children;
	}


	public function getTitle(): string
	{
		return $this->internal_name;
	}
	
	public function getInternalName(): string
	{
		return $this->internal_name;
	}
	
	public function setInternalName( string $internal_name ): void
	{
		$this->internal_name = $internal_name;
	}
	
	public function getInternalDescription(): string
	{
		return $this->internal_description;
	}
	
	public function setInternalDescription( string $internal_description ): void
	{
		$this->internal_description = $internal_description;
	}
	
	
	
	public function getParentId(): string
	{
		return $this->parent_id;
	}

	public function setParentId( string $parent_id ): void
	{
		$this->parent_id = $parent_id;
	}
	
	public function getParent(): Directory|null
	{
		if( !$this->parent_id ) {
			return null;
		}

		return Directory::get( $this->parent_id );
	}
	
	/**
	 * @return array<static>
	 */
	public function getPath(): array
	{
		$parent = $this;

		$path = [];

		do {
			array_unshift( $path, $parent );
		} while( ($parent = $parent->getParent()) );

		/** @phpstan-ignore return.type */
		return $path;

	}

	public function getFileExists( string $file_name ): false|Directory_File
	{

		foreach( $this->getFiles() as $existing_file ) {
			if( $existing_file->getFileName() == $file_name ) {
				return $existing_file;
			}
		}

		return false;
	}
	
	/**
	 * @param array<string> $file_ids
	 * @return void
	 */
	public function sortFiles( array $file_ids ) : void
	{
		$files = $this->getFiles();
		
		$index = 0;
		foreach($file_ids as $id) {
			$file = $files[$id]??null;
			if(!$file) {
				continue;
			}
			
			$file->setIndex( $index );
			
			$index++;
		}
	}
	
	public function resetFileSort() : void
	{
		$this->_files = null;
		
		$index = 0;
		foreach($this->getFiles() as $file) {
			$file->setIndex( $index );
			$index++;
		}
	}

	/**
	 * @return array<string,Directory_File>
	 */
	public function getFiles(): array
	{
		if( $this->_files === null ) {
			$this->_files = [];
			$files = Directory_File::getList( $this->id );
			$files->getQuery()->setOrderBy('index');
			
			foreach($files as $file) {
				$file->setDirectory( $this );
				$this->_files[$file->getId()] = $file;
			}
			
		}

		return $this->_files;
	}

	/**
	 * @param string $source_file_path
	 * @param null|string $source_file_name
	 *
	 * @return Directory_File
	 */
	public function addFile( string $source_file_path, ?string $source_file_name = null ): Directory_File
	{
		$this->getFiles();

		if( !$source_file_name ) {
			$source_file_name = basename( $source_file_path );
		}

		$pi = pathinfo( $source_file_name );

		$i = 0;
		while( ($existing_file = $this->getFileExists( $source_file_name )) ) {
			$i++;
			$ext = isset( $pi['extension'] ) && $pi['extension'] !== '' ? '.' . $pi['extension'] : '';
			$source_file_name = $pi['filename'] . '_' . $i . $ext;
		}

		$file = Directory_File::newFile(
			$this,
			count($this->_files),
			$source_file_path,
			$source_file_name
		);
		
		$this->_files[$file->getId()] = $file;
		
		$file->setIndex( count($this->_files) );

		return $file;

	}

	public function getBaseDirPath(): string
	{
		$base_dir = SysConf_Path::getFiles() . 'fs/'.$this->getId().'/';
		if( !IO_Dir::exists( $base_dir ) ) {
			IO_Dir::create( $base_dir );
		}

		return $base_dir;
	}
	
	public function getBaseURI(): string
	{
		return SysConf_URI::getFiles() . 'fs/'.$this->getId().'/';
	}

	public function getEditForm(): Form
	{
		if( !$this->_form_edit ) {
			$this->_form_edit = $this->createForm('directory_edit');


			$this->_form_edit->getField( 'parent_id' )->setErrorMessages([
				'unknown_parent' => 'Unknown parent',
			]);

			$this->_form_edit->getField( 'parent_id' )->setValidator( function( Form_Field_Hidden $field ) {

				$parent_id = $field->getValue();
				if( !$parent_id ) {
					return true;
				}

				if( !Directory::get( $parent_id ) ) {
					$field->setError('unknown_parent');
					return false;
				}
				return true;

			} );

		}

		return $this->_form_edit;
	}

	public function catchEditForm(): bool
	{
		return $this->getEditForm()->catch();
	}

	public function getAddForm(): Form
	{
		if( !$this->_form_add ) {

			$this->_form_add = $this->createForm('directory_add');

			$this->_form_add->getField( 'parent_id' )->setErrorMessages([
				'unknown_parent' => 'Unknown parent',
			]);

			$this->_form_add->getField( 'parent_id' )->setValidator( function( Form_Field_Hidden $field ) {

				$parent_id = $field->getValue();
				if( !$parent_id ) {
					return true;
				}

				if( !Directory::get( $parent_id ) ) {
					$field->setError('unknown_parent');

					return false;
				}
				return true;

			} );
		}

		return $this->_form_add;
	}
	
	public function catchAddForm(): bool
	{
		return $this->getAddForm()->catch();
	}

	public function getFileUploadForm(): Form
	{
		if( !$this->_form_file_upload ) {
			$file_field = new Form_Field_File( 'file', 'Upload file' );
			$file_field->setIsRequired( true );
			$file_field->setErrorMessages(
				[
					Form_Field::ERROR_CODE_EMPTY                => 'Please select file',
					Form_Field::ERROR_CODE_FILE_IS_TOO_LARGE    => '%file_name%: File is too large (%file_size%). Maximal file size is %max_file_size%',
					Form_Field::ERROR_CODE_DISALLOWED_FILE_TYPE => '%file_name%: Unsupported file type',
				]
			);

			if( ($allowed_mime_types = Directory_Config::getAllowedMimeTypes()) ) {
				$file_field->setAllowedMimeTypes( $allowed_mime_types );
			}

			if( ($maximal_file_size = Directory_Config::getMaximalFileSize()) ) {
				$file_field->setMaximalFileSize( $maximal_file_size );
			}

			$file_field->setAllowMultipleUpload( true );

			$this->_form_file_upload = new Form(
				'directory_file_upload', [$file_field]
			);

		}


		return $this->_form_file_upload;
	}

	/**
	 * @param bool $force_catch
	 *
	 * @return false|Directory_File[]
	 */
	public function catchFileUploadForm( bool $force_catch = false ): false|array
	{

		$form = $this->getFileUploadForm();

		if(
			!$form->catchInput( null, $force_catch ) ||
			!$form->validate()
		) {
			return false;
		}


		/**
		 * @var Form_Field_File $file_field
		 */
		$file_field = $form->getField( 'file' );


		$new_files = [];

		try {
			foreach($file_field->getValidFiles() as $file) {
				$new_files[] = $this->addFile(
					$file->getTmpFilePath(),
					$file->getFileName()
				);
			}
		} catch( Exception $e ) {
			$form->setCommonMessage( Tr::_( $e->getMessage() ) );

			return false;
		}


		return $new_files;
	}
	
	public function delete(): void
	{
		foreach( $this->getFiles() as $file ) {
			$file->delete();
		}

		foreach( $this->getChildren() as $ch ) {
			$ch->delete();
		}

		parent::delete();
	}
	
	public function getIsHidden(): bool
	{
		return $this->is_hidden;
	}
	
	public function setIsHidden( bool $is_hidden ): void
	{
		$this->is_hidden = $is_hidden;
	}
	
	public function getContextObjectClass(): string
	{
		return $this->context_object_class;
	}
	
	public function setContextObjectClass( string $context_object_class ): void
	{
		$this->context_object_class = $context_object_class;
	}
	
	public function getContextObjectId(): string
	{
		return $this->context_object_id;
	}
	
	public function setContextObjectId( string $context_object_id ): void
	{
		$this->context_object_id = $context_object_id;
	}
	
	public function getContextObjectSpecification(): string
	{
		return $this->context_object_specification;
	}
	
	public function setContextObjectSpecification( string $context_object_specification ): void
	{
		$this->context_object_specification = $context_object_specification;
	}
	
	public static function getByContext( string $context_object_class, string|int $context_object_id, string $context_object_specification='' ) : static
	{
		$directory = static::load([
			'context_object_class' => $context_object_class,
			'AND',
			'context_object_id' => $context_object_id,
			'AND',
			'context_object_specification' => $context_object_specification
		]);
		
		if(!$directory) {
			$directory = new static();
			$directory->setIsHidden( true );
			$directory->setContextObjectClass( $context_object_class );
			$directory->setContextObjectId( (string)$context_object_id );
			$directory->setContextObjectSpecification( $context_object_specification );
			$directory->save();
		}
		
		return $directory;
	}
	
	
}
