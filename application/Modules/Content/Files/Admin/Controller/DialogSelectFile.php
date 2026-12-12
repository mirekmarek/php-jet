<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Files\Admin;

use Jet\AJAX;
use Jet\Http_Headers;
use Jet\Http_Request;
use Jet\Locale;
use Jet\MVC_Controller_Router_CRUD;
use Jet\Tr;
use Jet\UI;
use JetApplicationModule\Content\Files\Entity\Directory;
use JetApplicationModule\Content\Files\Entity\Directory_File;

/**
 *
 */
class Controller_DialogSelectFile extends Controller_Main
{
	public function getControllerRouter(): MVC_Controller_Router_CRUD
	{
		if(!$this->router) {
			$this->router = parent::getControllerRouter();
			
			$this->router->addAction('get_file_meta_data')
				->setResolver(function() {
					$GET = Http_Request::GET();
					return $GET->getString('action')=='get_file_meta_data' && $GET->exists('file_id');
				});
		}
		
		return $this->router;
	}
	
	public function _initDirectories(): string
	{
		$GET = Http_Request::GET();
		
		$context_object_class = $GET->getString('context_object_class');
		$context_object_id = $GET->getString('context_object_id');
		$context_specification = $GET->getString('context_specification');
		
		$directory = Directory::getByContext($context_object_class, $context_object_id, $context_specification);
		if(!$GET->exists('id')) {
			Http_Headers::reload(set_GET_params: ['id'=>$directory->getId()]);
		}
		
		$this->view->setVar('select_file_mode', true);
		
		$tabs = UI::tabs(
			tabs: [
				'context' => Tr::_('Upload file'),
				'directory' => Tr::_('Select file from directory')
			],
			tab_url_creator: function( $tab ) use ($directory) {
				$get_params = [];
				$get_params['mode'] = $tab;
				if($tab=='context') {
					$get_params['id'] = $directory->getId();
				} else {
					$get_params['id'] =  '';
				}
				
				
				return Http_Request::currentURI(
					set_GET_params: $get_params
				);
			},
			selected_tab_id: $GET->getString('mode', default_value: 'context', valid_values: ['context', 'directory'] )
		);
		
		$this->view->setVar('dialog_tabs', $tabs);
		
		return parent::_initDirectories();
	}
	
	public function get_file_meta_data_Action() : void
	{
		$file_id = Http_Request::GET()->getString('file_id');
		
		$file = Directory_File::load( $file_id );
		
		$file_meta_data = null;
		if($file) {
			$file_meta_data = [
				'id' => $file->getId(),
				'URI' => $file->getURI(),
				'file_name' => $file->getFileName(),
				'file_size' => Locale::size( $file->getFileSize() ),
				'mime_type' => $file->getFileMimeType()
			];
		
		}
		
		AJAX::operationResponse(true, data: ['file'=>$file_meta_data]);
	}
	
	
}
