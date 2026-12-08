<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;


abstract class EMail_Template extends Template
{
	
	/**
	 * @var array<EMail_Template>|null
	 */
	protected static ?array $all_templates = null;
	protected static ?EMail_TemplateService $template_service = null;
	
	public static function getTemplateService(): ?EMail_TemplateService
	{
		return static::$template_service;
	}
	
	public static function setService( ?EMail_TemplateService $template_service ): void
	{
		static::$template_service = $template_service;
	}
	
	
	
	public function createEmail( Locale $locale, string $sepcification='', bool $template_must_be_active = true ) : ?Mailing_Email
	{
		if(!static::$template_service) {
			return null;
		}
		
		$template_text = static::$template_service->getTemplateText( $this, $locale, $sepcification );
		if(!$template_text) {
			return null;
		}
		
		if(
			!$template_text->getSenderEmail() ||
			!$template_text->getBodyHTML()
		) {
			return null;
		}
		
		if(
			!$template_text->getIsActive() &&
			$template_must_be_active
		) {
			return null;
		}
		
		$this->initialize( $locale, $sepcification );
		
		$placeholder = '%body%';
		
		
		$body_html = $template_text->getBodyHTML();
		
		$body_txt = $template_text->getBodyTxt();
		
		if($template_text->getLayoutId()) {
			$layout = static::$template_service->getLayout( $template_text->getLayoutId() );
			if($layout) {
				
				if(str_contains($layout->getLayoutHTML(), $placeholder)) {
					$body_html = str_replace($placeholder, $body_html, $layout->getLayoutHTML());
				}
				
				if(str_contains($layout->getLayoutTxt(), $placeholder)) {
					$body_txt = str_replace($placeholder, $body_txt, $layout->getLayoutTxt());
				}
			}
		}
		
		
		$email = new Mailing_Email();
		$email->setSenderEmail( $template_text->getSenderEmail() );
		$email->setSenderName( $template_text->getSenderName() );
		
		$email->setSubject( $this->process( $template_text->getSubject() ) );
		$email->setBodyTxt( $this->process( $body_txt ) );
		$email->setBodyHtml( $this->process( $body_html ) );
		
		foreach($template_text->getAttachments() as $attachment) {
			$email->addAttachments( $attachment->getPath(), $attachment->getName() );
		}
		
		$this->setupCreatedEMail( $sepcification, $email );
		
		return $email;
	}
	
	/**
	 * @param string|array<string> $to
	 * @param Locale $locale
	 * @param string $specification
	 * @return void
	 */
	public function sendEmail( string|array $to, Locale $locale, string $specification='' ) : void
	{
		$email = $this->createEmail( $locale, $specification );
		if(!$email) {
			return;
		}
		
		$email->setTo( $to );
		$email->send();
	}
	
	
	public function createTestEmail( Locale $locale, string $specification ) : Mailing_Email
	{
		$this->initTest( $locale, $specification );
		$email = $this->createEmail( $locale, $specification, false );
		
		return $email;
	}
	
	
	abstract public function getDefaultBodyTxt( Locale $locale ) : string;
	abstract public function getDefaultSubject( Locale $locale ) : string;
	abstract public function getDefaultBodyHTML( Locale $locale ) : string;
	
	/**
	 * @return array<string>
	 */
	public function getDefaultSpecifications(): array
	{
		return [''];
	}
	
	/**
	 * @return array<string,Locale>
	 */
	abstract public function getDefaultLocales() : array;
	
	/**
	 * @return array<EMail_Template>
	 */
	public static function findAllTemplates() : array
	{
		if(static::$all_templates===null) {
			static::$all_templates = [];
			
			foreach( Application_Service_List::findPossibleModules(EMail_Template_Provider::class) as $module) {
				/**
				 * @var EMail_Template_Provider&Application_Module $module
				 */
				Translator::setCurrentDictionaryTemporary(
					dictionary: $module->getModuleManifest()->getName(),
					action: function() use ($module) {
						$module_templates = $module->getEMailTemplates();
						foreach($module_templates as $template) {
							static::$all_templates[$template::class] = $template;
						}
					}
				);
				
				
			}
			
		}
		
		return static::$all_templates;
	}
	
	public static function installAllTemplates() : void
	{
		$templates = static::findAllTemplates();
		
		foreach( $templates as $template ) {
			foreach( $template->getDefaultSpecifications() as $specification ) {
				foreach( $template->getDefaultLocales() as $locale ) {
					static::$template_service->getTemplateText(
						template:  $template,
						locale: $locale,
						specification: $specification
					);
				}
			}
		}
	}
	
	public function setupCreatedEMail( string $specification, Mailing_Email $email ) : void
	{
	
	}
	
}