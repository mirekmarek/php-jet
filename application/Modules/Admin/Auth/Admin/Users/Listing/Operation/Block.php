<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\Auth\Admin\Users;

use Jet\Logger;

use Jet\UI_button;
use JetApplication\Admin_CRUD_Listing_Operation_Common;
use JetApplicationModule\Admin\Auth\Entity\Administrator;

class Listing_Operation_Block extends Admin_CRUD_Listing_Operation_Common
{
	public const KEY = 'block';
	protected string $title = 'Block users';
	protected string $button_label = 'Block users';
	protected string $button_class = UI_button::CLASS_DANGER;
	
	public function perform(): void
	{
		foreach( $this->getPefrormIds() as $id) {
			$user = Administrator::get( $id );
			if(
				!$user ||
				$user->isBlocked()
			) {
				continue;
			}
			
			
			$user->block();
			$user->save();
			
			Logger::success(
				event: 'admin_blocked',
				event_message: 'Administrator '.$user->getUsername().' ('.$user->getId().') has been blocked',
				context_object_id: $user->getId(),
				context_object_name: $user->getUsername()
			);
		}
	}
}