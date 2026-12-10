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
use Jet\DataModel_Fetch_Instances;
use Jet\Form_Definition;
use Jet\Form_Field;
use Jet\Locale;
use Jet\Data_DateTime;
use Jet\MVC;
use Jet\DataModel_IDController_UniqueString;
use Jet\Form;
use Jet\MVC_Cache;
use JetApplication\Admin_CRUD_Entity_Interface;
use JetApplication\Application_Web;

/**
 *
 */
#[DataModel_Definition(
	name: 'article',
	database_table_name: 'articles',
	id_controller_class: DataModel_IDController_UniqueString::class,
	id_controller_options: [
		'id_property_name' => 'id'
	]
)]
class Article extends DataModel implements Admin_CRUD_Entity_Interface
{
	
	
	protected ?Form $_form_add = null;
	
	protected ?Form $_form_edit = null;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_ID,
		is_id: true
	)]
	protected string $id = '';
	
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
		max_len: 255
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_INPUT,
		label: 'Internal name:',
		is_required: true,
		error_messages: [
		]
	)]
	protected string $internal_name = '';

	#[DataModel_Definition(
		type: DataModel::TYPE_STRING,
		max_len: 65536
	)]
	#[Form_Definition(
		type: Form_Field::TYPE_TEXTAREA,
		label: 'Internal description:',
		is_required: false,
		error_messages: [
		]
	)]
	protected string $internal_description = '';
	
	
	/**
	 * @var array<string,Article_Localized>
	 */
	#[DataModel_Definition(
		type: DataModel::TYPE_DATA_MODEL,
		data_model_class: Article_Localized::class
	)]
	#[Form_Definition(is_sub_forms:true)]
	protected array $localized = [];
	
	
	public function __construct()
	{
		parent::__construct();
		$this->afterLoad();
	}

	/**
	 *
	 */
	public function afterLoad(): void
	{

		$localized = [];
		foreach( static::getLocales() as $lc_str => $locale ) {

			if( !isset( $this->localized[$lc_str] ) ) {
				
				$localized[$lc_str] = new Article_Localized( $this->getId(), $locale );
			} else {
				$localized[$lc_str] = $this->localized[$lc_str];
			}
			
			$localized[$lc_str]->setArticle( $this );
		}
		
		$this->localized = $localized;

	}

	/**
	 * @return array<string,Locale>
	 */
	public static function getLocales() : array
	{
		/** @phpstan-ignore return.type */
		return Application_Web::getBase()->getLocales();
	}

	/**
	 *
	 * @param string $id
	 *
	 * @return static|null
	 */
	public static function get( string $id ): static|null
	{
		return static::load( $id );
	}

	/**
	 * @return DataModel_Fetch_Instances|static[]
	 * @noinspection PhpDocSignatureInspection
	 */
	public static function getList(): iterable
	{
		return static::fetchInstances();
	}

	/**
	 * @return string
	 */
	public function getId(): string
	{
		return $this->id;
	}


	/**
	 * @return Data_DateTime
	 */
	public function getDateTime(): Data_DateTime
	{
		return $this->date_time;
	}

	/**
	 * @param Locale|null $locale
	 *
	 * @return Article_Localized
	 */
	public function getLocalized( ?Locale $locale = null ): Article_Localized
	{
		if( !$locale ) {
			$locale = MVC::getLocale();
		}
		return $this->localized[$locale->toString()];
	}

	/**
	 * @param Data_DateTime|string $date_time
	 */
	public function setDateTime( Data_DateTime|string $date_time ): void
	{
		$this->date_time = Data_DateTime::catchDateTime( $date_time );
	}

	/**
	 * @return array<static>|DataModel_Fetch_Instances
	 */
	public static function getListForCurrentLocale(): array|DataModel_Fetch_Instances
	{
		$list = static::fetchInstances(
			[
				'article_localized.locale' => MVC::getLocale(),
				'AND',
				'article_localized.is_active' => true
			]
		);
		$list->getQuery()->setOrderBy( '-date_time' );

		return $list;
	}
	
	/**
	 * @return array<static>|DataModel_Fetch_Instances
	 */
	public static function getListForLocale( Locale $locale ): array|DataModel_Fetch_Instances
	{
		$list = static::fetchInstances(
			[
				'article_localized.locale' => $locale,
			]
		);
		$list->getQuery()->setOrderBy( '-date_time' );
		
		return $list;
	}
	

	/**
	 * @param string $path
	 * @param Locale $locale
	 *
	 * @return static|null
	 */
	public static function resolveArticleByURL( string $path, Locale $locale ): static|null
	{
		$current_article = null;
		if( str_ends_with( $path, '.html' ) ) {
			$current_article = static::load(
				[
					'article_localized.URI_fragment' => $path,
					'AND',
					'article_localized.locale'       => $locale
				]
			);
		}

		/**
		 * @var static|null $current_article
		 */
		return $current_article;
	}

	/**
	 * @param Locale|null $locale
	 * @return string
	 */
	public function getUrl( ?Locale $locale=null ): string
	{
		return $this->getLocalized($locale)->getURL();
	}

	/**
	 * @param Locale|null $locale
	 * @return string
	 */
	public function getTitle( ?Locale $locale=null ): string
	{
		return $this->getLocalized($locale)->getTitle();
	}


	/**
	 * @param Locale|null $locale
	 * @return string
	 */
	public function getAnnotation( ?Locale $locale=null ): string
	{
		return $this->getLocalized($locale)->getAnnotation();
	}
	
	
	/**
	 * @param Locale|null $locale
	 * @return string
	 */
	public function getText( ?Locale $locale=null ): string
	{
		return $this->getLocalized($locale)->getText();
	}
	
	
	/**
	 * @param Locale|null $locale
	 * @return string
	 */
	public function getTitleImage( ?Locale $locale=null ): string
	{
		return $this->getLocalized($locale)->getTitleImage();
	}
	

	/**
	 * @return Form
	 */
	public function getEditForm(): Form
	{
		if( $this->_form_edit === null ) {
			$this->_form_edit = $this->createForm('article_edit');
		}

		return $this->_form_edit;
	}

	/**
	 * @return bool
	 */
	public function catchEditForm(): bool
	{
		return $this->getEditForm()->catch();
	}


	/**
	 * @return Form
	 */
	public function getAddForm(): Form
	{
		if( !$this->_form_add ) {
			$this->_form_add = $this->createForm('article_add');
		}

		return $this->_form_add;
	}

	/**
	 * @return bool
	 */
	public function catchAddForm(): bool
	{
		return $this->getAddForm()->catch();
	}

	/**
	 *
	 */
	public function afterUpdate(): void
	{
		MVC_Cache::reset();
	}

	/**
	 *
	 */
	public function afterDelete(): void
	{
		MVC_Cache::reset();
	}

	/**
	 *
	 */
	public function afterAdd(): void
	{
		MVC_Cache::reset();
	}

	public function setInternalName( string $value ) : void
	{
		$this->internal_name = $value;
	}

	public function getInternalName() : string
	{
		return $this->internal_name;
	}

	public function setInternalDescription( string $value ) : void
	{
		$this->internal_description = $value;
	}

	public function getInternalDescription() : string
	{
		return $this->internal_description;
	}
}