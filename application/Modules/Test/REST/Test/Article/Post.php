<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Test\REST;

use Jet\Data_DateTime;

use JetApplicationModule\Content\Articles\Entity\Article;


/**
 *
 */
class Test_Article_Post extends Test_Abstract
{


	/**
	 * @return string
	 */
	protected function _getTitle(): string
	{
		return 'Add (POST) - valid';
	}

	/**
	 *
	 */
	public function test(): void
	{

		$data = [
			'internal_name' => 'REST API test '.time()
		];

		foreach( Article::getLocales() as $locale_str => $locale ) {
			$data['localized'][$locale_str] = [
				'is_active'  => true,
				'date_time'  => Data_DateTime::now()->toString(),
				'title'      => 'test title (' . $locale->getLanguageName( $locale ) . ') ' . time(),
				'annotation' => 'annotation annotation',
				'text'       => 'text text text',
			];
		}

		$this->client->post( 'article', $data );

	}
}
