<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Files\Entity;

use Jet\DataModel_Fetch_Instances;
use Jet\Http_Request;
use Jet\IO_File;
use Jet\IO_Dir;
use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\DataModel_IDController_UniqueString;
use JetApplication\Application_Service_General_FileManager_File;

#[DataModel_Definition(
	name: 'file',
	database_table_name: 'files_directories_files',
	id_controller_class: DataModel_IDController_UniqueString::class
)]
class Directory_File extends DataModel implements Application_Service_General_FileManager_File
{

	#[DataModel_Definition(
		type: DataModel::TYPE_ID
	)]
	protected string $directory_id = '';
	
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
	
	protected ?Directory $__directory = null;
	
	public static function get( string $id ): static|null
	{
		return static::load( $id );
	}
	
	
	public static function newFile( Directory $directory,
	                                int       $index,
	                                string    $source_file_path,
	                                ?string   $source_file_name = null,
	): static
	{
		$source_file_name = $source_file_name ? : basename( $source_file_path );
		
		$file = new static();
		$file->getIDController()->generate();

		$file->setDirectory( $directory );
		
		$file->setFileName( $source_file_name );
		$file->setFileMimeType( IO_File::getMimeType( $source_file_path ) );
		$file->setFileSize( IO_File::getSize( $source_file_path ) );
		$file->setIndex( $index );
		$file->save();

		$offset_dir = $file->getDirectoryDirPath();


		if( !IO_Dir::exists( $offset_dir ) ) {
			IO_Dir::create( $offset_dir );
		}

		IO_Dir::create( $file->getDirPath() );

		IO_File::copy( $source_file_path, $file->getFilePath() );

		return $file;
	}

	public function getId(): string
	{
		return $this->id;
	}
	
	public function getAllFilesCount(): int
	{
		return static::fetchIDs()->getCount();
	}
	
	public function getDirectory(): Directory
	{
		if( !$this->__directory ) {
			$this->__directory = Directory::get( $this->directory_id );
		}

		return $this->__directory;
	}

	public function setDirectory( Directory $directory ): void
	{
		$this->directory_id = $directory->getId();

		$this->__directory = $directory;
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

	public function getDirectoryDirPath(): string
	{
		return $this->getDirectory()->getBaseDirPath() . '/';
	}

	public function getDirPath(): string
	{
		return $this->getDirectoryDirPath() . $this->getId() . '/';
	}

	public function getFilePath(): string
	{
		return $this->getDirPath() . $this->getFileName();
	}
	
	public function getDirectoryBaseURI() : string
	{
		return $this->getDirectory()->getBaseURI();
	}

	public function getBaseURI(): string
	{
		return $this->getDirectoryBaseURI() . $this->getId() . '/';
	}

	public function getURI(): string
	{
		return $this->getBaseURI() . rawurlencode( $this->getFileName() );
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
	 * @param string $directory_id (optional)
	 *
	 * @return DataModel_Fetch_Instances|static[]
	 * @noinspection PhpDocSignatureInspection
	 */
	public static function getList( string $directory_id = '' ): iterable
	{
		$where = [];

		if( $directory_id ) {
			$where['directory_id'] = $directory_id;
		}

		return static::fetchInstances( $where );
	}
	
	public function getDirectoryId(): string
	{
		return $this->directory_id;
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
