<?php
namespace JetApplicationModule\Content\InfoBoxes\Entity;

use Jet\DataModel_Helper;


DataModel_Helper::create( InfoBox::class );
DataModel_Helper::create( InfoBox_Localized::class );

Main::installPredefinedInfoBoxes();