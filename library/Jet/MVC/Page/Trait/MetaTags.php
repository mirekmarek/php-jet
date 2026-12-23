<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

/**
 *
 */
trait MVC_Page_Trait_MetaTags
{
	/**
	 * @var array<MVC_Page_MetaTag_Interface>
	 */
	#[Form_Definition(
		type: Form_Field::TYPE_META_TAGS,
		label: 'Meta Tags:',
	)]
	protected array $meta_tags = [];

	/**
	 * @return array<string,MVC_Page_MetaTag_Interface|MVC_Base_LocalizedData_MetaTag_Interface>
	 */
	public function getMetaTags(): array
	{
		$meta_tags = [];

		foreach( $this->getBase()->getLocalizedData( $this->getLocale() )->getDefaultMetaTags() as $mt ) {
			$key = $mt->getAttribute() . ':' . $mt->getAttributeValue();
			if( $key == ':' ) {
				$key = $mt->getContent();
			}
			$meta_tags[$key] = $mt;
		}

		foreach( $this->meta_tags as $mt ) {
			$key = $mt->getAttribute() . ':' . $mt->getAttributeValue();
			if( $key == ':' ) {
				$key = $mt->getContent();
			}
			$meta_tags[$key] = $mt;
		}

		return $meta_tags;
	}

	public function setMetaTag( string $attribute, string $attribute_value, string $content ) : void
	{
		foreach($this->getMetaTags() as $meta_tag) {

			if(
				$meta_tag->getAttribute()==$attribute &&
				$meta_tag->getAttributeValue()==$attribute_value
			) {
				$meta_tag->setContent( $content );

				return;
			}

		}

		$meta_tag = Factory_MVC::getPageMetaTagInstance();
		$meta_tag->setAttribute($attribute);
		$meta_tag->setAttributeValue($attribute_value);
		$meta_tag->setContent($content);
		$this->addMetaTag($meta_tag);
	}

	/**
	 * @param array<MVC_Page_MetaTag_Interface|array<string,string>> $meta_tags
	 */
	public function setMetaTags( array $meta_tags ): void
	{
		$this->meta_tags = [];
		
		/**
		 * @var MVC_Page_MetaTag_Interface $class_name
		 */
		$class_name = Factory_MVC::getPageMetaTagClassName();
		
		
		foreach( $meta_tags as $meta_tag ) {
			if(is_array($meta_tag)) {
				$meta_tag = $class_name::_createByData( $this, $meta_tag );
			}

			
			$this->addMetaTag( $meta_tag );
		}
	}
	
	public function addMetaTag( MVC_Page_MetaTag_Interface $meta_tag ): void
	{

		$meta_tag->setPage( $this );
		$this->meta_tags[] = $meta_tag;
	}

}