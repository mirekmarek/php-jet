<?php

use Jet\MVC_Layout;
use Jet\SysConf_URI;
use JetApplication\Application_Service_Web;

/**
 * @var MVC_Layout $this
 */

$this->requireMainCssFile( SysConf_URI::getCss().'ui-base.css' );
$this->requireMainCssFile( 'https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/all.min.css' );

Application_Service_Web::UI()->requireModuleCSS('main.css');

