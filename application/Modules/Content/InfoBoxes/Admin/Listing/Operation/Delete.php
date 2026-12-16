<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\InfoBoxes\Admin;

use JetApplication\Admin_CRUD_Listing_Operation_Delete;

class Listing_Operation_Delete extends Admin_CRUD_Listing_Operation_Delete {
	protected string $deleted_log_event = 'info_box_deleted';
	protected string $deleted_log_message = 'Info Box deleted';
	protected string $deleted_ui_message = 'Info Box <b>%TITLE%</b> has been deleted';
}