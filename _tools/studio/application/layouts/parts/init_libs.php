<?php
use Jet\MVC_Layout;
use Jet\SysConf_URI;

/**
 * @var MVC_Layout $this
 */


$this->requireMainCssFile( 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css' );
$this->requireMainCssFile( 'https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/all.min.css' );
$this->requireMainCssFile( 'https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css' );
$this->requireMainCssFile( SysConf_URI::getCss().'main.css?v=9' );

$this->requireMainJavascriptFile( 'https://code.jquery.com/jquery-3.5.1.js' );
$this->requireMainJavascriptFile( 'https://code.jquery.com/ui/1.11.4/jquery-ui.js' );
$this->requireMainJavascriptFile( 'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js' );
$this->requireMainJavascriptFile( 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js' );
$this->requireMainJavascriptFile( SysConf_URI::getJs().'JetAjaxForm.js?v=1' );
$this->requireMainJavascriptFile( SysConf_URI::getJs().'tabs-a11y.js?v=1' );
$this->requireMainJavascriptFile( SysConf_URI::getJs().'dialog-a11y.js?v=1' );



