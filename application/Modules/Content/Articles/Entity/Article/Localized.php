<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Articles\Entity;

use Jet\Data_DateTime;
use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\DataModel_Related_1toN;
use Jet\DataModel_IDController_Passive;

use Jet\Form_Definition;

use Jet\Locale;
use Jet\Form_Field;
use Jet\MVC;
use JetApplication\Admin_Form_Field_ImageSelect;
use JetApplication\Admin_Form_Field_WYSIWYG;
use JetApplication\Application_Service_General;
use JetApplication\Application_Service_General_ImageManager_Image;
use JetApplication\Application_Web;
use JetApplication\Entity_Definition;
use JetApplication\Entity_HasURL_Interface;
use JetApplication\Entity_HasURL_Trait;
use JetApplication\Entity_IsLocalized_Item_Interface;
use JetApplication\Entity_IsLocalized_Item_Trait;


#[DataModel_Definition(
	name: 'article_localized',
	database_table_name: 'articles_localized',
	id_controller_class: DataModel_IDController_Passive::class,
	parent_model_class: Article::class
)]
#[Entity_Definition(
	URI_fragment_suffix: '.html'
)]
class Article_Localized extends DataModel_Related_1toN implements
	Entity_IsLocalized_Item_Interface,
	Entity_HasURL_Interface
{
	use Entity_IsLocalized_Item_Trait;
	use Entity_HasURL_Trait;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_BOOL,
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_CHECKBOX,
		label: 'Is active',
	)]
	protected bool $is_active = true;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_DATE_TIME,
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_DATE_TIME,
		label: 'Date and time:',
		is_required: false,
		error_messages: [
			Form_Field::ERROR_CODE_INVALID_FORMAT => 'Invalid date format'
		]
	)]
	protected ?Data_DateTime $date_time = null;
	
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 100,
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Title',
		is_required: false,
		error_messages: [
			Form_Field::ERROR_CODE_EMPTY => 'Please enter title'
		]
	)]
	protected string $title = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 65536,
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_TEXTAREA,
		label: 'Annotation',
	)]
	protected string $annotation = '';


	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 655360,
	)]
	#[Form_Definition(
		type: Admin_Form_Field_WYSIWYG::TYPE,
		label: 'Text',
	)]
	protected string $text = '';

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 255
	)]
	#[Form_Definition(
		type: Admin_Form_Field_ImageSelect::TYPE,
		label: 'Title image',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $title_image = '';

	
	public function getIsActive(): bool
	{
		return $this->is_active;
	}
	
	public function setIsActive( bool $is_active ): void
	{
		$this->is_active = $is_active;
	}
	
	
	public function getDateTime(): ?Data_DateTime
	{
		return $this->date_time;
	}
	
	public function setDateTime( Data_DateTime|string $date_time ): void
	{
		$this->date_time = Data_DateTime::catchDateTime( $date_time );
	}
	
	

	public function getTitle(): string
	{
		return $this->title;
	}

	public function setTitle( string $title ): void
	{
		$this->title = $title;
		
		$this->URI_fragment = $this->generateUrlFragment( $this->title );
	}
	
	
	public function generateUrlFragmentExistsChecker( string $URI_fragment ) : bool
	{
		$q = [
			'URI_fragment' => $URI_fragment,
			'AND',
			'locale'       => $this->locale,
		];
		
		if( !$this->getIsNew() ) {
			$q[] = 'AND';
			$q['master_entity_id!='] = $this->master_entity_id;
		}
		
		return (bool)static::getBackendInstance()->getCount( static::createQuery( $q ) );
	}
	
	
	
	public function getAnnotation(): string
	{
		return $this->annotation;
	}

	public function setAnnotation( string $annotation ): void
	{
		$this->annotation = $annotation;
	}

	public function getText( bool $process_text = false ): string
	{
		if($process_text) {
			$text = $this->text;
			Application_Service_General::LinksManager()?->processLinks( $text );
			return $text;
		}
		
		return $this->text;
	}
	
	public function setText( string $text ): void
	{
		$this->text = $text;
	}

	public function setTitleImage( string $value ) : void
	{
		$this->title_image = $value;
	}

	public function getTitleImage() : string
	{
		return $this->title_image;
	}
	
	public function getTitleImg() : ?Application_Service_General_ImageManager_Image
	{
		if(!$this->title_image) {
			return null;
		}
		
		return Application_Service_General::ImageManager()?->getImage( $this->title_image )??null;
	}
	
	public function getURL(): string
	{
		$base_page = MVC::getPage(
			page_id: 'articles',
			locale: $this->getLocale(),
			base_id: Application_Web::getBaseId()
		);
		
		return $base_page->getURL( [$this->getURIFragment()], [] );
	}

	
	public static function resolveArticleByURL( string $path, Locale $locale ): static|null
	{
		$suffix = static::getURIFragmentSuffix();
		
		$current_article = null;
		if( str_ends_with( $path, $suffix ) ) {
			$current_article = static::load(
				[
					'URI_fragment' => $path,
					'AND',
					'locale'       => $locale
				]
			);
		}
		
		/**
		 * @var static|null $current_article
		 */
		return $current_article;
	}
	
}