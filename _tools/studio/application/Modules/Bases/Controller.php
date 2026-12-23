<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetStudioModule\Bases;

use JetStudio\JetStudio_Module_Controller;

use Jet\AJAX;
use Jet\Http_Request;
use JetStudio\JetStudio;

class Controller extends JetStudio_Module_Controller
{
	
	protected function resolve() : string
	{
		$action = Http_Request::GET()->getString('action');

		
		if(
			$action=='create_new_base' ||
			$action=='generate_id'
		) {
			return $action;
		}
		
		
		if( !Main::getCurrentBase() ) {
			return 'default';
		}
		
		return match($action) {
			'locale_add' => 'locale_add',
			'locale_sort' => 'locale_sort',
			default => 'edit'
		};
	}
	
	public function default_Action() : void
	{
		$this->output('dashboard');
	}
	
	public function create_new_base_Action() : void
	{
		Handler_CreateNew::handle();
		$this->output('create');
	}
	
	public function locale_add_Action() : void
	{
		Handler_AddLocale::handle();
	}
	
	public function locale_sort_Action() : void
	{
		Handler_SortLocales::handle();
	}
	
	public function edit_Action() : void
	{
		Handler_Edit::handle();
		$this->output('edit');
	}
	
	public function generate_id_Action() : void
	{
		$name = Http_Request::GET()->getString( 'name' );
		
		$id = JetStudio::generateIdentifier( $name, function( $id ) {
			return Main::baseExists( $id );
		} );
		
		
		AJAX::commonResponse(
			[
				'id' => $id
			]
		);
	}
}