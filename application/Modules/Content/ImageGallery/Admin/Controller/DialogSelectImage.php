<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\ImageGallery\Admin;

use Jet\Http_Headers;
use Jet\Http_Request;
use Jet\Tr;
use Jet\UI;
use JetApplicationModule\Content\ImageGallery\Entity\Gallery;

/**
 *
 */
class Controller_DialogSelectImage extends Controller_Main
{
	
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
	
	
}