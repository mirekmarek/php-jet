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
use Jet\DataModel_Fetch_Instances;
use Jet\DataModel_Related_1toN;
use Jet\DataModel_IDController_Passive;

use Jet\Form_Definition;

use Jet\Locale;
use Jet\MVC;
use Jet\Data_Text;
use Jet\Form_Field;
use JetApplication\Admin_Form_Field_ImageSelect;
use JetApplication\Admin_Form_Field_WYSIWYG;
use JetApplication\Application_Service_General;
use JetApplication\Application_Service_General_ImageManager_Image;


#[DataModel_Definition(
	name: 'article_localized',
	database_table_name: 'articles_localized',
	id_controller_class: DataModel_IDController_Passive::class,
	parent_model_class: Article::class
)]
class Article_Localized extends DataModel_Related_1toN
{
	protected Article $_article;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_ID,
		is_id: true,
		related_to: 'main.id',
		do_not_export: true
	)]
	protected string|null $article_id = '';
	
	#[DataModel_Definition(
		type: DataModel::TYPE_LOCALE,
		is_id: true,
		do_not_export: true
	)]
	protected Locale|null $locale;
	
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
		max_len: 255,
		is_key: true
	)]
	protected string $URI_fragment = '';
	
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

	/**
	 *
	 * @param string|null $article_id
	 * @param Locale|null $locale
	 */
	public function __construct( ?string $article_id = null, ?Locale $locale = null )
	{
		parent::__construct();
		$this->article_id = $article_id;
		$this->locale = $locale;
	}

	public function getArticle(): Article
	{
		return $this->_article;
	}

	public function setArticle( Article $article ): void
	{
		$this->_article = $article;
	}


	public function getArrayKeyValue(): string
	{
		return $this->locale->toString();
	}

	public function getArticleId(): string
	{
		return $this->article_id;
	}

	public function setArticleId( string $article_id ): void
	{
		$this->article_id = $article_id;
	}
	
	public function getLocale(): Locale
	{
		return $this->locale;
	}

	public function setLocale( Locale|string $locale ): void
	{
		if( !($locale instanceof Locale) ) {
			$locale = new Locale( $locale );
		}
		$this->locale = $locale;
	}
	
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
	
	
	public function getURL(): string
	{
		return MVC::getPage()->getURL( [$this->getURIFragment()], [] );
	}

	public function getURIFragment(): string
	{
		return $this->URI_fragment;
	}

	public function getTitle(): string
	{
		return $this->title;
	}

	public function setTitle( string $title ): void
	{
		$this->title = $title;

		$article_i = $this;

		$check_callback = function( $URI_fragment ) use ( $article_i ) {
			return $article_i->getUriFragmentExists( $URI_fragment );
		};

		$this->URI_fragment = $this->generateUrlFragment( $this->title, $check_callback, '.html' );
	}

	public function getUriFragmentExists( string $URI_fragment ): bool
	{
		$q = [
			'URI_fragment' => $URI_fragment,
			'AND',
			'locale'       => $this->locale,
		];

		if( !$this->getIsNew() ) {
			$q[] = 'AND';
			$q['article_id!='] = $this->article_id;
		}

		return (bool)static::getBackendInstance()->getCount( static::createQuery( $q ) );
	}
	
	public function generateUrlFragment( string $URI_fragment,
	                                     callable $exists_checker,
	                                     string $suffix = '',
	                                     bool $remove_accents = true ): string
	{

		if( $remove_accents ) {
			$URI_fragment = Data_Text::removeAccents( $URI_fragment );
		}

		$URI_fragment = str_replace( ' ', '-', $URI_fragment );
		$URI_fragment = preg_replace( '~([-]{2,})~', '-', $URI_fragment );

		$replace = [
			'!',
			'@',
			'#',
			'$',
			'%',
			'^',
			'&',
			'*',
			'(',
			')',
			'+',
			'=',
			'.',
			'\'',
			'"',
			'/',
			'<',
			'>',
			';',
			'?',
			'{',
			'}',
			'[',
			']',
			'|',
		];
		$URI_fragment = str_replace( $replace, '', $URI_fragment );

		$URI_fragment = rawurlencode( $URI_fragment );

		$max_suffix_no = 9999;

		if( $exists_checker( $URI_fragment . $suffix ) ) {
			$_id = substr( $URI_fragment, 0, 255 - strlen( (string)$max_suffix_no ) );

			for( $c = 1; $c <= $max_suffix_no; $c++ ) {
				$URI_fragment = $_id . $c;

				if( !$exists_checker( $URI_fragment . $suffix ) ) {
					break;
				}
			}
		}


		return $URI_fragment . $suffix;
	}

	public function getAnnotation(): string
	{
		return $this->annotation;
	}

	public function setAnnotation( string $annotation ): void
	{
		$this->annotation = $annotation;
	}

	public function getText(): string
	{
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
	
	/**
	 * @return array<static>|DataModel_Fetch_Instances
	 */
	public static function getListForCurrentLocale(): array|DataModel_Fetch_Instances
	{
		$list = static::fetchInstances(
			[
				'locale' => MVC::getLocale(),
				'AND',
				'is_active' => true
			]
		);
		$list->getQuery()->setOrderBy( '-date_time' );
		
		return $list;
	}
	
	/**
	 * @param Locale $locale
	 * @return array<static>|DataModel_Fetch_Instances
	 */
	public static function getListForLocale( Locale $locale ): array|DataModel_Fetch_Instances
	{
		$list = static::fetchInstances(
			[
				'locale' => $locale,
			]
		);
		
		$list->getQuery()->setOrderBy( '-date_time' );
		
		return $list;
	}
	
	
	
	public static function resolveArticleByURL( string $path, Locale $locale ): static|null
	{
		$current_article = null;
		if( str_ends_with( $path, '.html' ) ) {
			$current_article = Article_Localized::load(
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