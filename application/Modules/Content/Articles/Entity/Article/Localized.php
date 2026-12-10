<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Content\Articles\Entity;

use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\DataModel_Related_1toN;
use Jet\DataModel_IDController_Passive;

use Jet\Form_Definition;

use Jet\Locale;
use Jet\MVC;
use Jet\Data_Text;
use Jet\Form_Field;
use JetApplication\Admin_Form_Field_ImageSelect;
use JetApplication\Admin_Form_Field_WYSIWYG;

/**
 *
 */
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

	/**
	 * @return Article
	 */
	public function getArticle(): Article
	{
		return $this->_article;
	}

	/**
	 * @param Article $article
	 */
	public function setArticle( Article $article ): void
	{
		$this->_article = $article;
	}


	/**
	 * @return string
	 */
	public function getArrayKeyValue(): string
	{
		return $this->locale->toString();
	}

	/**
	 * @return string
	 */
	public function getArticleId(): string
	{
		return $this->article_id;
	}

	/**
	 * @param string $article_id
	 */
	public function setArticleId( string $article_id ): void
	{
		$this->article_id = $article_id;
	}


	/**
	 * @return Locale
	 */
	public function getLocale(): Locale
	{
		return $this->locale;
	}

	/**
	 * @param Locale|string $locale
	 */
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
	
	

	/**
	 * @return string
	 */
	public function getURL(): string
	{
		return MVC::getPage()->getURL( [$this->getURIFragment()], [] );
	}

	/**
	 * @return string
	 */
	public function getURIFragment(): string
	{
		return $this->URI_fragment;
	}

	/**
	 * @return string
	 */
	public function getTitle(): string
	{
		return $this->title;
	}

	/**
	 * @param string $title
	 */
	public function setTitle( string $title ): void
	{
		$this->title = $title;

		$article_i = $this;

		$check_callback = function( $URI_fragment ) use ( $article_i ) {
			return $article_i->getUriFragmentExists( $URI_fragment );
		};

		$this->URI_fragment = $this->generateUrlFragment( $this->title, $check_callback, '.html' );
	}

	/**
	 *
	 * @param string $URI_fragment
	 *
	 * @return bool
	 */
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

	/**
	 * Generates URI fragment:
	 *
	 *
	 * @param string $URI_fragment
	 *
	 * @param callable $exists_checker
	 * @param string $suffix (optional) example: .html
	 * @param bool $remove_accents (optional, Default: true)
	 *
	 * @return string
	 */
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

	/**
	 * @return string
	 */
	public function getAnnotation(): string
	{
		return $this->annotation;
	}

	/**
	 * @param string $annotation
	 */
	public function setAnnotation( string $annotation ): void
	{
		$this->annotation = $annotation;
	}

	/**
	 * @return string
	 */
	public function getText(): string
	{
		return $this->text;
	}

	/**
	 * @param string $text
	 */
	public function setText( string $text ): void
	{
		$this->text = $text;
	}

	/**
	 * @param string $value
	 */
	public function setTitleImage( string $value ) : void
	{
		$this->title_image = $value;
	}

	/**
	 * @return string
	 */
	public function getTitleImage() : string
	{
		return $this->title_image;
	}

}