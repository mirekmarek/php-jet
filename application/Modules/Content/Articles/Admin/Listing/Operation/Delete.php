<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Articles\Admin;

use JetApplication\Admin_CRUD_Listing_Operation_Delete;

class Listing_Operation_Delete extends Admin_CRUD_Listing_Operation_Delete {
	protected string $deleted_log_event = 'article_deleted';
	protected string $deleted_log_message = 'Article deleted';
	protected string $deleted_ui_message = 'Article <b>%TITLE%</b> has been deleted';
}