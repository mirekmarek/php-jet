<?php
namespace JetApplicationModule\Content\InfoBoxes\Entity;

use Jet\DataModel_Helper;
use Jet\IO_Dir;
use Jet\IO_File;


DataModel_Helper::create( InfoBox::class );
DataModel_Helper::create( InfoBox_Localized::class );


$root_dir = __DIR__.'/predefined/';
if(!IO_Dir::exists($root_dir)) {
	return;
}

$boxes = IO_Dir::getSubdirectoriesList( $root_dir );
foreach($boxes as $path=>$code) {
	$info_box = new InfoBox();
	$info_box->initLocalized();
	$info_box->setInternalName( $code );
	$info_box->setInternalCode( $code );
	
	foreach( $info_box::getLocales() as $locale ) {
		$content = '';
		$content_file_path = $path . $locale . '.html';
		if( IO_File::isReadable( $content_file_path ) ) {
			$content = IO_File::read( $content_file_path );
		} else {
			$content_file_path = $path . 'default.html';
			if( IO_File::isReadable( $content_file_path ) ) {
				$content = IO_File::read( $content_file_path );
			}
		}
		
		$info_box->getLocalized( $locale )->setContent( $content );
	}
	$info_box->save();
}