<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Files\REST;

use Jet\Application_Module;

/**
 *
 */
class Main extends Application_Module
{
	public const ACTION_GET_DIRECTORY = 'get_directory';
	public const ACTION_ADD_DIRECTORY = 'add_directory';
	public const ACTION_UPDATE_DIRECTORY = 'update_directory';
	public const ACTION_DELETE_DIRECTORY = 'delete_directory';
	
	public const ACTION_ADD_FILE = 'add_file';
	public const ACTION_UPDATE_FILE = 'update_file';
	public const ACTION_DELETE_FILE = 'delete_file';

}
