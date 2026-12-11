<?php

use Jet\MVC_Layout;
use Jet\SysConf_URI;

/**
 * @var MVC_Layout $this
 */


$this->requireMainCssFile( 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css' );
$this->requireMainCssFile( 'https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/all.min.css' );

$this->requireMainCssFile( SysConf_URI::getCss() . 'admin_main.css?v=20261211' );

$this->requireMainJavascriptFile( SysConf_URI::getJs() . 'JetAjaxForm.js?v=1' );
$this->requireMainJavascriptFile( SysConf_URI::getJs() . 'cookies.js?v=1' );
$this->requireMainJavascriptFile( SysConf_URI::getJs() . 'ui.js?v=1' );

$this->requireMainJavascriptFile( SysConf_URI::getJs() . 'tabs-a11y.js?v=1' );
$this->requireMainJavascriptFile( SysConf_URI::getJs() . 'dialog-a11y.js?v=1' );
