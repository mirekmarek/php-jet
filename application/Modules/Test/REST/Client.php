<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Test\REST;

use Jet\MVC_Page_Interface;
use JetApplication\Application_REST;
use CURLFile;
use RuntimeException;

/**
 *
 */
class Client
{
	public const METHOD_POST = 'POST';
	public const METHOD_GET = 'GET';
	public const METHOD_DELETE = 'DELETE';
	public const METHOD_PUT = 'PUT';
	
	public const HTTP_STATUS_OK = 200;
	
	/**
	 * @var string
	 */
	protected string $username = '';
	
	/**
	 * @var string
	 */
	protected string $password = '';
	
	/**
	 * @var ?MVC_Page_Interface
	 */
	protected ?MVC_Page_Interface $root_page = null;
	
	/**
	 * @var string
	 */
	protected string $error_message = '';
	
	/**
	 * @var string
	 */
	protected string $request = '';
	
	/**
	 * @var ?array
	 * @phpstan-ignore missingType.iterableValue
	 */
	protected ?array $request_data = null;
	
	/**
	 * @var string|array
	 * @phpstan-ignore missingType.iterableValue
	 */
	protected string|array $request_body = '';
	
	/**
	 * @var int
	 */
	protected int $response_status = 0;
	
	/**
	 * @var string
	 */
	protected string $response_header = '';
	
	/**
	 * @var string|bool
	 */
	protected string|bool $response_body = false;
	
	/**
	 * @var array|null|false
	 * @phpstan-ignore missingType.iterableValue
	 */
	protected array|null|false $response_data = null;
	
	
	/**
	 * Client constructor.
	 *
	 * @param string $username
	 * @param string $password
	 */
	public function __construct( string $username = '', string $password = '' )
	{
		if( !$username ) {
			$session = Main::getSession();
			
			$username = $session->getValue( 'username' );
			$password = $session->getValue( 'password' );
		}
		
		$this->username = $username;
		$this->password = $password;
		
		$base = Application_REST::getBase();
		$this->root_page = $base->getHomepage($base->getDefaultLocale());
	}
	
	
	/**
	 *
	 * @param string $method
	 * @param string $object
	 * @param array<string,mixed> $data
	 * @param array<string,mixed> $get_params
	 * @param string $upload_file_path
	 *
	 * @return bool
	 */
	public function exec( string $method,
	                      string $object,
	                      array $data = [],
	                      array $get_params = [],
	                      string $upload_file_path = '' ): bool
	{
		$this->error_message = '';
		$this->request = '';
		$this->request_data = null;
		$this->request_body = '';
		$this->response_status = 0;
		$this->response_header = '';
		$this->response_body = false;
		$this->response_data = null;
		
		$headers = [];
		$temp_handle = null;
		
		if( str_ends_with( $object, '/' ) ) {
			$object = substr( $object, 0, -1 );
		}
		
		$URL = $this->root_page->getURL( explode( '/', $object ), $get_params );
		
		$curl_handle = curl_init();
		
		if( $this->username ) {
			curl_setopt( $curl_handle, CURLOPT_USERPWD, $this->username . ':' . $this->password );
		}
		
		/** @phpstan-ignore argument.type */
		curl_setopt( $curl_handle, CURLOPT_URL, $URL );
		
		switch( $method ) {
			case self::METHOD_GET:
				curl_setopt( $curl_handle, CURLOPT_HTTPGET, true );
				break;
			case self::METHOD_DELETE:
				curl_setopt( $curl_handle, CURLOPT_CUSTOMREQUEST, self::METHOD_DELETE );
				break;
			case self::METHOD_POST:
				curl_setopt( $curl_handle, CURLOPT_POST, true );
				
				if( $upload_file_path ) {
					$this->request_body = [
						'file' => new CURLFile( $upload_file_path )
					];
				} else {
					$headers[] = 'Content-Type: application/json';
					
					$this->request_data = $data;
					$this->request_body = (string)json_encode( $data, flags: JSON_THROW_ON_ERROR );
				}
				
				curl_setopt( $curl_handle, CURLOPT_POSTFIELDS, $this->request_body );
				$headers[] = 'Expect:';
				break;
			case self::METHOD_PUT:
				$this->request_data = $data;
				$this->request_body = (string)json_encode( $data, flags: JSON_THROW_ON_ERROR );
				
				$temp_handle = fopen( 'php://temp', 'w+' );
				if($temp_handle===false) {
					throw new RuntimeException('Unable to create tmp file');
				}
				fwrite( $temp_handle, $this->request_body );
				rewind( $temp_handle );
				$f_stat = fstat( $temp_handle );
				/** @var array<string,mixed> $f_stat */
				curl_setopt( $curl_handle, CURLOPT_PUT, true );
				curl_setopt( $curl_handle, CURLOPT_INFILE, $temp_handle );
				curl_setopt( $curl_handle, CURLOPT_INFILESIZE, $f_stat['size'] );
				$headers[] = 'Content-Type: application/json';
				$headers[] = 'Expect:';
				break;
		}
		
		curl_setopt( $curl_handle, CURLOPT_RETURNTRANSFER, true );
		curl_setopt( $curl_handle, CURLOPT_VERBOSE, true );
		curl_setopt( $curl_handle, CURLOPT_HEADER, true );
		curl_setopt( $curl_handle, CURLINFO_HEADER_OUT, true );
		curl_setopt( $curl_handle, CURLOPT_HTTPHEADER, $headers );
		
		$this->response_body = curl_exec( $curl_handle );
		
		if( $temp_handle ) {
			fclose( $temp_handle );
		}
		
		if( $this->response_body === false ) {
			$this->error_message = 'CURL_ERR:' . curl_errno( $curl_handle ) . ' - ' . curl_error( $curl_handle );
			return false;
		}
		
		/** @phpstan-ignore assign.propertyType */
		$this->request = curl_getinfo( $curl_handle, CURLINFO_HEADER_OUT );
		$this->response_status = curl_getinfo( $curl_handle, CURLINFO_HTTP_CODE );
		
		$header_size = curl_getinfo( $curl_handle, CURLINFO_HEADER_SIZE );
		/** @phpstan-ignore argument.type */
		$this->response_header = substr( $this->response_body, 0, $header_size );
		/** @phpstan-ignore argument.type */
		$this->response_body = substr( $this->response_body, $header_size );
		
		$result = false;
		
		$this->response_data = json_decode( $this->response_body, true );
		
		if( !is_array( $this->response_data ) ) {
			$this->error_message = 'JSON parse error';
		} else {
			if( $this->response_status === self::HTTP_STATUS_OK ) {
				$result = true;
			}
		}
		
		return $result;
	}
	
	/**
	 * @param string $object
	 * @param array<string,mixed> $get_params
	 *
	 * @return bool
	 */
	public function get( string $object, array $get_params = [] ): bool
	{
		return $this->exec( static::METHOD_GET, $object, [], $get_params );
	}
	
	/**
	 * @param string $object
	 *
	 * @return bool
	 */
	public function delete( string $object ): bool
	{
		return $this->exec( static::METHOD_DELETE, $object, [], [] );
	}
	
	/**
	 * @param string $object
	 * @param array $data
	 * @param string $upload_file_path
	 *
	 * @return bool
	 * @phpstan-ignore missingType.iterableValue
	 */
	public function post( string $object, array $data, string $upload_file_path = '' ): bool
	{
		return $this->exec( static::METHOD_POST, $object, $data, [], $upload_file_path );
	}
	
	/**
	 * @param string $object
	 * @param array $data
	 *
	 * @return bool
	 * @phpstan-ignore missingType.iterableValue
	 */
	public function put( string $object, array $data ): bool
	{
		return $this->exec( static::METHOD_PUT, $object, $data );
	}
	
	/**
	 * @return string
	 */
	public function request(): string
	{
		return $this->request;
	}
	
	/**
	 * @return string|array
	 * @phpstan-ignore missingType.iterableValue
	 */
	public function requestBody(): string|array
	{
		return $this->request_body;
	}
	
	/**
	 * @return array|null
	 * @phpstan-ignore missingType.iterableValue
	 */
	public function requestData(): array|null
	{
		return $this->request_data;
	}
	
	/**
	 * @return string
	 */
	public function errorMessage(): string
	{
		return $this->error_message;
	}
	
	/**
	 * @return int
	 */
	public function responseStatus(): int
	{
		return $this->response_status;
	}
	
	/**
	 * @return string
	 */
	public function responseHeader(): string
	{
		return $this->response_header;
	}
	
	/**
	 * @return string
	 */
	public function responseBody(): string
	{
		return (string) $this->response_body;
	}
	
	/**
	 * @return array|null|false
	 * @phpstan-ignore missingType.iterableValue
	 */
	public function responseData(): array|null|false
	{
		return $this->response_data;
	}
}