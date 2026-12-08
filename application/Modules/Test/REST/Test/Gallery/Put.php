<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Test\REST;


/**
 *
 */
class Test_Gallery_Put extends Test_Abstract
{

	/**
	 * @return bool
	 */
	public function isEnabled(): bool
	{
		return is_array($this->data['galleries']) && count( $this->data['galleries'] ) > 0;
	}

	/**
	 * @return string
	 */
	protected function _getTitle(): string
	{
		return 'Update (PUT) - valid';
	}

	/**
	 *
	 */
	public function test(): void
	{
		$gallery = $this->data['galleries'][0];
		$id = $gallery['id'];

		$data = [
			'parent_id' => $gallery['parent_id'],
			'internal_name' => 'test ' . time()
		];


		$this->client->put( 'gallery/' . $id, $data );

	}
}
