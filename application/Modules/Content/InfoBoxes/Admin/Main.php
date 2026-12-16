<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\InfoBoxes\Admin;

use Jet\Application_Module;

/**
 *
 */
class Main extends Application_Module
{
	public const ADMIN_MAIN_PAGE = 'info-boxes';
	
	public const ACTION_GET = 'get_info_box';
	public const ACTION_ADD = 'add_info_box';
	public const ACTION_UPDATE = 'update_info_box';
	public const ACTION_DELETE = 'delete_info_box';

}