<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataModel_Fetch_Instances;
use Jet\Locale;

interface Entity_IsLocalized_Item_Interface
{
	
	public function getMasterEntity(): Entity_IsLocalized_Interface;
	
	public function setMasterEntity( Entity_IsLocalized_Interface $article ): void;
	
	
	public function getArrayKeyValue(): string;
	
	public function getMasterEntityId(): string;
	
	public function setMasterEntityId( string $entity_id ): void;
	
	public function getLocale(): Locale;
	
	public function setLocale( Locale|string $locale ): void;
	
	/**
	 * @return array<static>|DataModel_Fetch_Instances
	 */
	public static function getListForCurrentLocale(): array|DataModel_Fetch_Instances;
	
	/**
	 * @param Locale $locale
	 * @return array<static>|DataModel_Fetch_Instances
	 */
	public static function getListForLocale( Locale $locale ): array|DataModel_Fetch_Instances;
}