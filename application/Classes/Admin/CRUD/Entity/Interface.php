<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\Form;

interface Admin_CRUD_Entity_Interface {

	public function getId() : string|int;
	public function getTitle() : string;
	
	public function getEditForm() : Form;
	public function catchEditForm() : bool;
	
	public function getAddForm() : Form;
	public function catchAddForm() : bool;
	
	public function delete() : void;
	public function save() : void;
}