<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Images\Entity;

use Jet\BaseObject;
use Jet\Http_Request;
use Jet\Data_Image;
use Jet\IO_File;
use Jet\IO_Dir;
use Exception;
use JetApplication\Application_Service_General_ImageManager_Image_Thumbnail;

/**
 *
 */
class Gallery_Image_Thumbnail extends BaseObject implements Application_Service_General_ImageManager_Image_Thumbnail
{
	/**
	 * @var ?Gallery_Image
	 */
	protected ?Gallery_Image $image = null;

	/**
	 * @var int
	 */
	protected int $maximal_size_w = 0;
	/**
	 * @var int
	 */
	protected int $maximal_size_h = 0;

	/**
	 * @var string
	 */
	protected string $dir_path = '';

	/**
	 * @var string
	 */
	protected string $path = '';

	/**
	 * @var string
	 */
	protected string $URI = '';

	/**
	 * @var bool
	 */
	protected bool $generated = false;

	/**
	 * @var ?Data_Image
	 */
	protected ?Data_Image $real_image = null;

	/**
	 * Gallery_Image_Thumbnail constructor.
	 *
	 * @param Gallery_Image $image
	 * @param int $maximal_size_w
	 * @param int $maximal_size_h
	 */
	public function __construct( Gallery_Image $image, int $maximal_size_w, int $maximal_size_h )
	{

		$this->image = $image;

		$key = $maximal_size_w . 'x' . $maximal_size_h;

		$file_name = $key . pathinfo( $image->getFileName(), PATHINFO_EXTENSION );

		$this->dir_path = $image->getDirPath() . '_thb_/';
		$this->path = $this->dir_path . $file_name;
		$this->maximal_size_h = $maximal_size_h;
		$this->maximal_size_w = $maximal_size_w;

		$this->URI = $image->getBaseURI() . '_thb_/' . $file_name;

	}

	/**
	 * @param bool $regenerate
	 */
	public function generate( bool $regenerate = false ) : void
	{
		if( $this->generated ) {
			return;
		}


		if(
			$regenerate ||
			!IO_File::exists( $this->path )
		) {
			if( !IO_File::isReadable( $this->image->getFilePath() ) ) {
				return;
			}

			if( !IO_Dir::exists( $this->dir_path ) ) {
				IO_Dir::create( $this->dir_path );
			}

			$image_file = new Data_Image( $this->image->getFilePath() );
			$image_file->createThumbnail(
				$this->path,
				$this->maximal_size_w,
				$this->maximal_size_h
			);

			$this->real_image = null;

		}

		$this->generated = true;

	}

	/**
	 * @return string
	 */
	public function getURI() : string
	{
		$this->generate();

		if( !$this->generated ) {
			return '';
		}

		return $this->URI;
	}

	/**
	 * @return string
	 */
	public function getPath() : string
	{
		$this->generate();

		return $this->path;
	}

	/**
	 * @return string
	 */
	public function getDirPath() : string
	{
		$this->generate();

		return $this->dir_path;
	}

	/**
	 * @return int
	 */
	public function getMaximalSizeW() : int
	{
		return $this->maximal_size_w;
	}

	/**
	 * @return int
	 */
	public function getMaximalSizeH() : int
	{
		return $this->maximal_size_h;
	}

	/**
	 *
	 */
	public function delete(): void
	{
		if( IO_File::exists( $this->path ) ) {
			IO_File::delete( $this->path );
		}

	}

	/**
	 * @return string
	 */
	public function __toString() : string
	{
		try {
			$URI = $this->getURI();
		} catch( Exception $e ) {
			$URI = '';
		}

		return $URI;
	}

	/**
	 * @return Data_Image
	 */
	public function getRealImage() : Data_Image
	{
		if( !$this->real_image ) {
			$this->generate();
			$this->real_image = new Data_Image( $this->path );
		}

		return $this->real_image;
	}

	/**
	 * @return int
	 */
	public function getWidth() : int
	{
		return $this->getRealImage()->getWidth();
	}

	/**
	 * @return int
	 */
	public function getHeight() : int
	{
		return $this->getRealImage()->getHeight();
	}

	/**
	 * @return string
	 */
	public function getMimeType() : string
	{
		return $this->getRealImage()->getMimeType();
	}
	
	
	/**
	 * @return array<string,string|int>
	 */
	public function jsonSerialize(): array
	{
		return [
			'maximal_size_w' => $this->maximal_size_w,
			'maximal_size_h' => $this->maximal_size_h,
			'real_size_w'    => $this->getRealImage()->getWidth(),
			'real_size_h'    => $this->getRealImage()->getHeight(),
			'file_size'      => IO_File::getSize( $this->getPath() ),
			'URL'            => Http_Request::baseURL() . $this->getURI()
		];
	}

	/**
	 * @return string
	 */
	public function toJSON(): string
	{
		return json_encode( $this->jsonSerialize(), flags: JSON_THROW_ON_ERROR );
	}
}