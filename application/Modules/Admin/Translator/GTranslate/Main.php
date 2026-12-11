<?php
/**
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\Translator\GTranslate;

use Jet\Application_Module;
use Jet\Locale;
use Jet\MVC;
use JetApplication\Admin_ControlCentre;
use JetApplication\Admin_ControlCentre_Module_Interface;
use JetApplication\Admin_ControlCentre_Module_Trait;
use JetApplication\AppConfig_ModuleConfig_General;
use JetApplication\AppConfig_ModuleConfig_ModuleHasConfig_General_Interface;
use JetApplication\AppConfig_ModuleConfig_ModuleHasConfig_General_Trait;
use JetApplication\Application_Service_Admin_Translator;
use JetApplicationModule\Admin\Translator\GTranslate\GTClient\Translator;

class Main extends Application_Module implements
	Application_Service_Admin_Translator,
	AppConfig_ModuleConfig_ModuleHasConfig_General_Interface,
	Admin_ControlCentre_Module_Interface
{
	use AppConfig_ModuleConfig_ModuleHasConfig_General_Trait;
	use Admin_ControlCentre_Module_Trait;
	
	protected string $control_centre_group = Admin_ControlCentre::GROUP_SYSTEM;
	protected bool $control_cnter_specification_mode = false;
	protected string $control_centre_title = 'Google Translate';
	protected string $control_centre_icon = 'earth-europe';
	protected int $control_centre_priority = 1;

	
	public function getCongig(): Config_General|AppConfig_ModuleConfig_General
	{
		return $this->getGeneralConfig();
	}
	
	public function isReady() : bool
	{
		$cfg = $this->getCongig();
		/** @var Config_General $cfg */
		return $cfg->isReady();
	}
	
	protected function getClient() : ?Translator
	{
		$cfg = $this->getCongig();
		/** @var Config_General $cfg */
		if(!$cfg->getGoogleApiKey()) {
			return null;
		}
		
		return new Translator( $cfg->getGoogleApiKey() );
	}
	
	public function translateText( Locale $from, Locale $to, string $text ) : string
	{
		if( strlen($text)<=255 ) {
			return $this->translateShortText( $from, $to, $text );
		} else {
			return $this->translateLongText( $from, $to, $text );
		}
	}
	
	public function translateShortText( Locale $from, Locale $to, string $text ): string
	{
		return $this->_translate( $from, $to, $text, 'translateText' );
	}
	
	public function translateLongText( Locale $from, Locale $to, string $text ): string
	{
		return $this->_translate( $from, $to, $text, 'translateHtml' );
	}
	
	protected function _translate( Locale $from, Locale $to, string $text, string $method ) : string
	{
		$client = $this->getClient();
		if(!$client) {
			return $text;
		}
		
		$from_lg = $from->getLanguage();
		$to_lg = $to->getLanguage();
		
		if($from_lg==$to_lg) {
			$translation = $text;
		} else {
			$translation =  $client->{$method}( $from_lg, $to_lg, $text );
		}
		
		$translation = str_replace('<br />', '<br>', $translation);
		$translation = str_replace('<br/>', '<br>', $translation);
		$translation = str_replace("<br>\n", '<br>', $translation);
		$translation = str_replace("<br>\n", '<br>', $translation);
		$translation = str_replace("<br>\n", '<br>', $translation);
		$translation = str_replace("<br>", "<br>\n", $translation);
		
		/** @phpstan-ignore cast.string */
		return (string)$translation;
	}
	
	public function getServiceURL(): string
	{
		return MVC::getPage('google-translator-service')->getNonSchemaURL();
	}
}