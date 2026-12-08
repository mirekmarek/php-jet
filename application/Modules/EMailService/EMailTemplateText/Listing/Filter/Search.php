<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\EMailService;

use JetApplication\Admin_CRUD_Listing_Filter_Search;

class EMailTemplateText_Listing_Filter_Search extends Admin_CRUD_Listing_Filter_Search {
	
	public function generateWhere(): void
	{
		if( $this->search ) {
			$search = '%' . $this->search . '%';
			$this->listing->addFilterWhere( [
				'internal_name *'      => $search,
				'OR',
				'template_class_name *' => $search,
			] );
		}
	}
}