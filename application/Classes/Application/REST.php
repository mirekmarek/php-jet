<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\EMail_Template;
use Jet\Logger;
use Jet\MVC;
use Jet\MVC_Base_Interface;
use Jet\MVC_Router;
use Jet\Auth;

/**
 *
 */
class Application_REST
{
	/**
	 * @return string
	 */
	public static function getBaseId(): string
	{
		return 'rest';
	}

	/**
	 * @return MVC_Base_Interface
	 */
	public static function getBase(): MVC_Base_Interface
	{
		return MVC::getBase( static::getBaseId() );
	}

	/**
	 * @param MVC_Router $router
	 */
	public static function init( MVC_Router $router ): void
	{
		/** @phpstan-ignore argument.type */
		Logger::setLogger( Application_Service_REST::Logger() );
		
		/** @phpstan-ignore argument.type */
		EMail_Template::setService( Application_Service_General::EMailTemplateService() );
		
		/** @phpstan-ignore argument.type */
		Auth::setController( Application_Service_REST::AuthController() );
		
		Admin_Form_Field_ImageSelect::register();
		
	}

}