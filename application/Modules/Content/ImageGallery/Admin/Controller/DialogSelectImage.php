<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\ImageGallery\Admin;

use Jet\AJAX;
use Jet\Http_Headers;
use Jet\Http_Request;
use Jet\MVC_Controller_Router_CRUD;
use Jet\Tr;
use Jet\UI;
use JetApplicationModule\Content\ImageGallery\Entity\Gallery;
use JetApplicationModule\Content\ImageGallery\Entity\Gallery_Image;

/**
 *
 */
class Controller_DialogSelectImage extends Controller_Main
{
	public function getControllerRouter(): MVC_Controller_Router_CRUD
	{
		if(!$this->router) {
			$this->router = parent::getControllerRouter();
			
			$this->router->addAction('get_image_meta_data')
				->setResolver(function() {
					$GET = Http_Request::GET();
					return $GET->getString('action')=='get_image_meta_data' && $GET->exists('image_id');
				});
		}
		
		return $this->router;
	}
	
	public function _initGalleries(): string
	{
		$GET = Http_Request::GET();
		
		$context_object_class = $GET->getString('context_object_class');
		$context_object_id = $GET->getString('context_object_id');
		$context_specification = $GET->getString('context_specification');
		
		$gallery = Gallery::getByContext($context_object_class, $context_object_id, $context_specification);
		if(!$GET->exists('id')) {
			Http_Headers::reload(set_GET_params: ['id'=>$gallery->getId()]);
		}
		
		$this->view->setVar('select_image_mode', true);
		
		$tabs = UI::tabs(
			tabs: [
    			'context' => Tr::_('Uplad image'),
				'gallery' => Tr::_('Select image from the gallery')
			],
			tab_url_creator: function( $tab ) use ($gallery) {
				$get_params = [];
				$get_params['mode'] = $tab;
				if($tab=='context') {
					$get_params['id'] = $gallery->getId();
				} else {
					$get_params['id'] =  '';
				}
				
				
				return Http_Request::currentURI(
					set_GET_params: $get_params
				);
			},
			selected_tab_id: $GET->getString('mode', default_value: 'context', valid_values: ['context', 'gallery'] )
		);
		
		$this->view->setVar('dialog_tabs', $tabs);
		
		return parent::_initGalleries();
	}
	
	public function get_image_meta_data_Action() : void
	{
		$image_id = Http_Request::GET()->getString('image_id');
		
		$image = Gallery_Image::load( $image_id );
		
		$image_meta_data = null;
		if($image) {
			$thb = $image->getThumbnail(Main::STD_THB_W, Main::STD_THB_H);
			
			$image_meta_data = [
				'id' => $image->getId(),
				'URI' => $image->getURI(),
				'thb_URI' => $thb->getURI()
			];
		
		}
		
		AJAX::operationResponse(true, data: ['image'=>$image_meta_data]);
	}
	
	
}