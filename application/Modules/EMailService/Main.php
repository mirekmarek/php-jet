<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\EMailService;

use Jet\Application_Module;
use Jet\EMail_Template;
use Jet\EMail_Template_Text_Interface;
use Jet\EMail_Template_Layout_Interface;
use Jet\Locale;
use JetApplication\Application_Service_General_EMailTemplate;

class Main extends Application_Module implements Application_Service_General_EMailTemplate {

    public const ACTION_GET_TEMPLATE = 'get_template';
	public const ACTION_UPDATE_TEMPLATE = 'update_template';
	
	public const ACTION_GET_LAYOUT = 'get_layout';
	public const ACTION_UPDATE_LAYOUT = 'update_layout';
	public const ACTION_ADD_LAYOUT = 'add_layout';
	public const ACTION_DELETE_LAYOUT = 'delete_layout';
	
	
	public function getTemplateText( EMail_Template $template, Locale $locale, string $specification = '' ): ?EMail_Template_Text_Interface
	{
		$text = EMailTemplateText::load([
			'template_class_name' => $template::class,
			'AND',
			'locale' => $locale,
			'AND',
			'specification' => $specification
		]);
		
		
		
		if(!$text) {
			$text = new EMailTemplateText();
			$text->setTemplateClassName( $template::class );
			$text->setLocale( $locale );
			$text->setSpecification($specification);
			
			$text->setInternalName( $template->getInternalName() );
			$text->setInternalDescription( $template->getInternalDescription() );
			
			$text->setSubject( $template->getDefaultSubject( $locale ) );
			$text->setBodyHtml( $template->getDefaultBodyHTML( $locale ) );
			$text->setBodyTxt( $template->getDefaultBodyTxt( $locale ) );
			
			$text->save();
		}
		
		return $text;
	}
	
	public function getLayout( string $layout_id ): ?EMail_Template_Layout_Interface
	{
		return EMailLayout::get( $layout_id );
	}
}