<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\Admin\Auth\Admin\Users;


use Jet\Locale;
use Jet\Tr;
use Jet\UI;
use Jet\UI_badge;
use JetApplication\Admin_CRUD_Listing_Column_SimpleText;
use JetApplicationModule\Admin\Auth\Entity\Administrator;

class Listing_Column_IsBlocked extends Admin_CRUD_Listing_Column_SimpleText
{
	public const KEY = 'is_blocked';
	protected string $title = 'Is blocked';
	
	
	
	public function getOrderByAsc(): array|string
	{
		return '+user_is_blocked';
	}
	
	public function getOrderByDesc(): array|string
	{
		return '-user_is_blocked';
	}

	
	protected function getText( mixed $item ): string
	{
		/** @var Administrator $item */
		if($item->isBlocked()):
			if(($till=$item->isBlockedTill())):
				return UI::badge(
					UI_badge::DANGER,
					Tr::_('User is blocked till %till_date%', [
						'till_date'=>Locale::dateAndTime($till)
					])
				);
			else:
				return UI::badge( UI_badge::DANGER, Tr::_('User is blocked' ) );
			endif;
		else:
			return UI::badge( UI_badge::INFO, Tr::_('User is not blocked' ) );
		endif;
	}
	
	public function getExportData( mixed $item ) : string
	{
		return strip_tags( $this->getText( $item ) );
	}
}