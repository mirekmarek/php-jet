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
use Jet\Form_Definition;
use Jet\Locale;
use Jet\DataModel_IDController_UniqueString;
use Jet\MVC_Cache;
use JetApplication\Entity_HasInternalParams_Trait;
use JetApplication\Entity_Interface;
use JetApplication\Entity_IsLocalized_Interface;
use JetApplication\Entity_IsLocalized_Trait;
use JetApplication\Entity_Trait;
use JetApplication\Application_Web;


/**
 * @method Article_Localized getLocalized(?Locale $locale = null)
 */
#[DataModel_Definition(
	name: 'article',
	database_table_name: 'articles',
	id_controller_class: DataModel_IDController_UniqueString::class,
	id_controller_options: [
		'id_property_name' => 'id'
	]
)]
class Article extends DataModel implements
	Entity_Interface,
	Entity_IsLocalized_Interface
{
	use Entity_Trait;
	use Entity_IsLocalized_Trait;
	use Entity_HasInternalParams_Trait;
	
	
	#[DataModel_Definition(
		type: DataModel::TYPE_ID,
		is_id: true
	)]
	protected string $id = '';
	
	/**
	 * @var array<string,Article_Localized>
	 */
	#[DataModel_Definition(
		type: DataModel::TYPE_DATA_MODEL,
		data_model_class: Article_Localized::class
	)]
	#[Form_Definition(is_sub_forms:true)]
	protected array $localized = [];
	
	
	/**
	 * @return array<string,Locale>
	 */
	public static function getLocales() : array
	{
		/** @phpstan-ignore return.type */
		return Application_Web::getBase()->getLocales();
	}
	
	
	public function afterUpdate(): void
	{
		MVC_Cache::reset();
	}
	
	public function afterDelete(): void
	{
		MVC_Cache::reset();
	}

	public function afterAdd(): void
	{
		MVC_Cache::reset();
	}

	
	public function getTitle(): string
	{
		return $this->getInternalName();
	}
}