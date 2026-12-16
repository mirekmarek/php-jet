<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Articles\Admin;

use JetApplication\Admin_CRUD_Listing_Filter_Search;

class Listing_Filter_Search extends Admin_CRUD_Listing_Filter_Search
{
	public function generateWhere(): void
	{
		if( $this->search ) {
			$search = '%' . $this->search . '%';
			$this->listing->addFilterWhere( [
				'internal_name *'       => $search,
				'OR',
				'internal_description *'       => $search,
				'OR',
				'article_localized.title *'      => $search,
				'OR',
				'article_localized.annotation *' => $search,
				'OR',
				'article_localized.text *'       => $search,
			] );
		}
	}
}