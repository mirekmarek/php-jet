<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Application_Service_MetaInfo;
use Jet\Data_Paginator;

#[Application_Service_MetaInfo(
	group: Application_Service_Web::GROUP,
	is_mandatory: true,
	name:  'Web UI module',
	description: ''
)]
interface Application_Service_Web_UI
{
	public function initUI() : void;
	
	public function renderPaginator( Data_Paginator $paginator ) : string;
	
}