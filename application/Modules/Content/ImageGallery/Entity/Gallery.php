<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\ImageGallery\Entity;

use JetApplication\Admin_CRUD_Entity_Interface;

use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\DataModel_Fetch_Instances;
use Jet\DataModel_Query;
use Jet\DataModel_IDController_UniqueString;

use Jet\Form;
use Jet\Form_Definition;
use Jet\Form_Field;
use Jet\Form_Field_FileImage;
use Jet\Form_Field_Hidden;

use Jet\SysConf_Path;
use Jet\Tr;
use Jet\Data_Tree;
use Jet\IO_Dir;

use Jet\SysConf_URI;
use Jet\Exception;


#[DataModel_Definition(
	name: 'gallery',
	database_table_name: 'image_galleries',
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
		'related_to_class_name' => Gallery_Image::class,
		'join_by_properties' => [
			'id' => 'gallery_id'
		],
		'join_type' => DataModel_Query::JOIN_TYPE_LEFT_OUTER_JOIN
	]
)]
class Gallery extends DataModel implements Admin_CRUD_Entity_Interface
{
	protected ?Form $_form_add = null;
	protected ?Form $_form_edit = null;
	protected ?Form $_form_image_upload = null;
	protected ?Form $_form_image_delete = null;
	
	protected static ?Data_Tree $_tree = null;

	/**
	 * @var array<string|int,static>
	 */
	protected static array $__galleries = [];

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
	 * @var iterable<string,Gallery_Image>|null
	 * @noinspection PhpDocFieldTypeMismatchInspection
	 */
	protected ?iterable $_images = null;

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

		if( !isset( static::$__galleries[$id] ) ) {
			$s_id = $id;


			if( !($instance = static::load( $id )) ) {
				return null;
			}
			
			static::$__galleries[$s_id] = $instance;

			return $instance;
		}

		return static::$__galleries[$id];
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
	public static function getRootGalleries(): iterable
	{
		return static::fetchInstances( ['parent_id' => ''] );
	}



	/**
	 * @param string $search
	 *
	 * @return Gallery[]
	 */
	public static function search( string $search ): iterable
	{

		$search = '%' . $search . '%';

		return static::fetchInstances(
			[
				'internal_name *' => $search,
				'OR',
				'image.file_name *'         => $search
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
			static::$_tree->getRootNode()->setLabel( Tr::_( 'Galleries' ) );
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
	
	public function getParent(): Gallery|null
	{
		if( !$this->parent_id ) {
			return null;
		}

		return Gallery::get( $this->parent_id );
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

	public function getImageExists( string $file_name ): false|Gallery_Image
	{

		foreach( $this->getImages() as $existing_image ) {
			if( $existing_image->getFileName() == $file_name ) {
				return $existing_image;
			}
		}

		return false;
	}
	
	/**
	 * @param array<string> $image_ids
	 * @return void
	 */
	public function sortImages( array $image_ids ) : void
	{
		$images = $this->getImages();
		
		$index = 0;
		foreach($image_ids as $id) {
			$image = $images[$id]??null;
			if(!$image) {
				continue;
			}
			
			$image->setIndex( $index );
			
			$index++;
		}
	}
	
	public function resetImageSort() : void
	{
		$this->_images = null;
		
		$index = 0;
		foreach($this->getImages() as $image) {
			$image->setIndex( $index );
			$index++;
		}
	}

	/**
	 * @return Gallery_Image[]
	 */
	public function getImages(): iterable
	{
		if( $this->_images === null ) {
			$this->_images = [];
			$images = Gallery_Image::getList( $this->id );
			$images->getQuery()->setOrderBy('index');
			
			foreach($images as $image) {
				$image->setGallery( $this );
				$this->_images[$image->getId()] = $image;
			}
			
		}

		return $this->_images;
	}

	/**
	 * @param string $source_file_path
	 * @param null|string $source_file_name
	 *
	 * @return Gallery_Image
	 */
	public function addImage( string $source_file_path, ?string $source_file_name = null ): Gallery_Image
	{
		$this->getImages();

		if( !$source_file_name ) {
			$source_file_name = basename( $source_file_path );
		}

		$pi = pathinfo( $source_file_name );

		$i = 0;
		while( ($existing_image = $this->getImageExists( $source_file_name )) ) {
			$i++;
			/** @phpstan-ignore offsetAccess.notFound */
			$source_file_name = $pi['filename'] . '_' . $i . '.' . $pi['extension'];
		}

		$image = Gallery_Image::newImage(
			$this,
			count($this->_images),
			$source_file_path,
			$source_file_name
		);

		/** @phpstan-ignore offsetAccess.nonOffsetAccessible */
		$this->_images[$image->getId()] = $image;
		
		$image->setIndex( count($this->_images) );

		return $image;

	}

	public function getBaseDirPath(): string
	{
		$base_dir = SysConf_Path::getImages() . 'gallery/'.$this->getId().'/';
		if( !IO_Dir::exists( $base_dir ) ) {
			IO_Dir::create( $base_dir );
		}

		return $base_dir;
	}
	
	public function getBaseURI(): string
	{
		return SysConf_URI::getImages() . 'gallery/'.$this->getId().'/';
	}

	public function getEditForm(): Form
	{
		if( !$this->_form_edit ) {
			$this->_form_edit = $this->createForm('gallery_edit');


			$this->_form_edit->getField( 'parent_id' )->setErrorMessages([
				'unknown_parent' => 'Unknown parent',
			]);

			$this->_form_edit->getField( 'parent_id' )->setValidator( function( Form_Field_Hidden $field ) {

				$parent_id = $field->getValue();
				if( !$parent_id ) {
					return true;
				}

				if( !Gallery::get( $parent_id ) ) {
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

			$this->_form_add = $this->createForm('gallery_add');

			$this->_form_add->getField( 'parent_id' )->setErrorMessages([
				'unknown_parent' => 'Unknown parent',
			]);

			$this->_form_add->getField( 'parent_id' )->setValidator( function( Form_Field_Hidden $field ) {

				$parent_id = $field->getValue();
				if( !$parent_id ) {
					return true;
				}

				if( !Gallery::get( $parent_id ) ) {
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

	public function getImageUploadForm(): Form
	{
		if( !$this->_form_image_upload ) {
			$image_field = new Form_Field_FileImage( 'file', 'Upload image' );
			$image_field->setIsRequired( true );
			$image_field->setErrorMessages(
				[
					Form_Field::ERROR_CODE_EMPTY                => 'Please select image',
					Form_Field::ERROR_CODE_FILE_IS_TOO_LARGE    => '%file_name%: File is too large (%file_size%). Maximal file size is %max_file_size%',
					Form_Field::ERROR_CODE_DISALLOWED_FILE_TYPE => '%file_name%: Unsupported file type',
				]
			);
			$image_field->setMaximalSize(
				Gallery_Config::getDefaultMaxW(),
				Gallery_Config::getDefaultMaxH()
			);

			$image_field->setAllowMultipleUpload( true );

			$this->_form_image_upload = new Form(
				'gallery_image_upload', [$image_field]
			);

		}


		return $this->_form_image_upload;
	}

	/**
	 * @param bool $force_catch
	 *
	 * @return false|Gallery_Image[]
	 */
	public function catchImageUploadForm( bool $force_catch = false ): false|array
	{

		$form = $this->getImageUploadForm();

		if(
			!$form->catchInput( null, $force_catch ) ||
			!$form->validate()
		) {
			return false;
		}


		/**
		 * @var Form_Field_FileImage $img_field
		 */
		$img_field = $form->getField( 'file' );


		$new_images = [];

		try {
			foreach($img_field->getValidFiles() as $file) {
				$new_images[] = $this->addImage(
					$file->getTmpFilePath(),
					$file->getFileName()
				);
			}
		} catch( Exception $e ) {
			$form->setCommonMessage( Tr::_( $e->getMessage() ) );

			return false;
		}


		return $new_images;
	}
	
	public function delete(): void
	{
		foreach( $this->getImages() as $image ) {
			$image->delete();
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
		$gallery = static::load([
			'context_object_class' => $context_object_class,
			'AND',
			'context_object_id' => $context_object_id,
			'AND',
			'context_object_specification' => $context_object_specification
		]);
		
		if(!$gallery) {
			$gallery = new static();
			$gallery->setIsHidden( true );
			$gallery->setContextObjectClass( $context_object_class );
			$gallery->setContextObjectId( (string)$context_object_id );
			$gallery->setContextObjectSpecification( $context_object_specification );
			$gallery->save();
		}
		
		return $gallery;
	}
	
	
}