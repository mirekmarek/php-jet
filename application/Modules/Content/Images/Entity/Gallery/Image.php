<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Images\Entity;

use Jet\Data_Image;
use Jet\DataModel_Fetch_Instances;
use Jet\Http_Request;
use Jet\IO_File;
use Jet\IO_Dir;
use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\DataModel_IDController_UniqueString;
use JetApplication\Application_Service_General_ImageManager_Image;

#[DataModel_Definition(
	name: 'image',
	database_table_name: 'image_galleries_images',
	id_controller_class: DataModel_IDController_UniqueString::class
)]
class Gallery_Image extends DataModel implements Application_Service_General_ImageManager_Image
{

	#[DataModel_Definition(
		type: DataModel::TYPE_ID
	)]
	protected string $gallery_id = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_ID,
		is_id: true
	)]
	protected string $id = '';

	#[DataModel_Definition(
		type: DataModel::TYPE_INT,
	)]
	protected int $index = 0;

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255,
	)]
	protected string $file_name = '';

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255,
	)]
	protected string $file_mime_type = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_INT,
	)]
	protected int $file_size = 0;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_INT,
	)]
	protected int $image_size_w = 0;

	#[DataModel_Definition(
		type: DataModel::TYPE_INT,
	)]
	protected int $image_size_h = 0;
	
	protected ?Gallery $__gallery = null;
	
	public static function get( string $id ): static|null
	{
		return static::load( $id );
	}
	
	
	public static function newImage( Gallery $gallery,
	                                 int     $index,
	                                 string  $source_file_path,
	                                 ?string $source_file_name = null,
	): static
	{
		$source_image_file = new Data_Image( $source_file_path );
		$source_file_name = $source_file_name ? : $source_image_file->getFileName();
		
		$image = new static();
		$image->getIDController()->generate();

		$image->setGallery( $gallery );
		
		$image->setImageSizeH( $source_image_file->getHeight() );
		$image->setImageSizeW( $source_image_file->getWidth() );
		$image->setFileName( $source_file_name );
		$image->setFileMimeType( $source_image_file->getMimeType() );
		$image->setFileSize( IO_File::getSize( $source_file_path ) );
		$image->setIndex( $index );
		$image->save();

		$offset_dir = $image->getGalleryDirPath();


		if( !IO_Dir::exists( $offset_dir ) ) {
			IO_Dir::create( $offset_dir );
		}

		IO_Dir::create( $image->getDirPath() );

		IO_File::copy( $source_file_path, $image->getFilePath() );

		return $image;
	}

	public function getId(): string
	{
		return $this->id;
	}
	
	public function getAllImagesCount(): int
	{
		return static::fetchIDs()->getCount();
	}
	
	public function getGallery(): Gallery
	{
		if( !$this->__gallery ) {
			$this->__gallery = Gallery::get( $this->gallery_id );
		}

		return $this->__gallery;
	}

	public function setGallery( Gallery $gallery ): void
	{
		$this->gallery_id = $gallery->getId();

		$this->__gallery = $gallery;
	}
	
	public function getIndex(): int
	{
		return $this->index;
	}
	
	public function setIndex( int $index ): void
	{
		$this->index = $index;
		
		if($this->getIsSaved()) {
			static::updateData(
				data: ['index'=>$this->index],
				where: ['id'=>$this->id]
			);
		}
	}

	public function getGalleryDirPath(): string
	{
		return $this->getGallery()->getBaseDirPath() . '/';
	}

	public function getDirPath(): string
	{
		return $this->getGalleryDirPath() . $this->getId() . '/';
	}

	public function getFilePath(): string
	{
		return $this->getDirPath() . $this->getFileName();
	}
	
	public function getGalleryBaseURI() : string
	{
		return $this->getGallery()->getBaseURI();
	}

	public function getBaseURI(): string
	{
		return $this->getGalleryBaseURI() . $this->getId() . '/';
	}

	public function getURI(): string
	{
		return $this->getBaseURI() . rawurldecode( $this->getFileName() );
	}

	public function getFileName(): string
	{
		return $this->file_name;
	}

	protected function setFileName( string $file_name ): void
	{
		$this->file_name = $file_name;
	}

	/**
	 *
	 * @param string $gallery_id (optional)
	 *
	 * @return DataModel_Fetch_Instances|static[]
	 * @noinspection PhpDocSignatureInspection
	 */
	public static function getList( string $gallery_id = '' ): iterable
	{
		$where = [];

		if( $gallery_id ) {
			$where['gallery_id'] = $gallery_id;
		}

		return static::fetchInstances( $where );
	}
	
	public function getGalleryId(): string
	{
		return $this->gallery_id;
	}

	public function getFileMimeType(): string
	{
		return $this->file_mime_type;
	}

	protected function setFileMimeType( string $file_mime_type ): void
	{
		$this->file_mime_type = $file_mime_type;
	}

	public function getFileSize(): int
	{
		return $this->file_size;
	}

	protected function setFileSize( int $file_size ): void
	{
		$this->file_size = $file_size;
	}

	public function getImageSizeH(): int
	{
		return $this->image_size_h;
	}

	protected function setImageSizeH( int $image_size_h ): void
	{
		$this->image_size_h = $image_size_h;
	}

	public function getImageSizeW(): int
	{
		return $this->image_size_w;
	}

	protected function setImageSizeW( int $image_size_w ): void
	{
		$this->image_size_w = $image_size_w;
	}
	
	public function getThumbnail( int $maximal_size_w, int $maximal_size_h ): Gallery_Image_Thumbnail
	{
		return new Gallery_Image_Thumbnail( $this, $maximal_size_w, $maximal_size_h );
	}

	public function afterDelete(): void
	{
		$path = $this->getDirPath();

		if( IO_Dir::exists( $path ) ) {
			IO_Dir::remove( $path );
		}
	}


	/**
	 *
	 */
	public function jsonSerialize(): array
	{

		$data = parent::jsonSerialize();

		$data['URL'] = Http_Request::baseURL() . $this->getURI();

		return $data;
	}

}