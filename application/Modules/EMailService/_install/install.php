<?php
namespace JetApplicationModule\EMailService;

use Jet\DataModel_Helper;
use Jet\EMail_Template;

DataModel_Helper::create( EMailTemplateText::class );
DataModel_Helper::create( EMailLayout::class );

EMail_Template::installAllTemplates();

