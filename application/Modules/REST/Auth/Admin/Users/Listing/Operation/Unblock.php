<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\REST\Auth\Admin\Users;

use Jet\Logger;

use Jet\UI_button;
use JetApplication\Admin_CRUD_Listing_Operation_Common;
use JetApplicationModule\REST\Auth\Entity\APIUser;

class Listing_Operation_Unblock extends Admin_CRUD_Listing_Operation_Common
{
	public const KEY = 'unblock';
	protected string $title = 'Unblock users';
	protected string $button_label = 'Unblock users';
	protected string $button_class = UI_button::CLASS_SUCCESS;
	
	public function perform(): void
	{
		foreach( $this->getPefrormIds() as $id) {
			$user = APIUser::get( $id );
			if(
				!$user ||
				!$user->isBlocked()
			) {
				continue;
			}
			
			
			$user->unBlock();
			$user->save();
			
			Logger::success(
				event: 'api_user_unblocked',
				event_message: 'User '.$user->getUsername().' ('.$user->getId().') has been unblocked',
				context_object_id: $user->getId(),
				context_object_name: $user->getUsername()
			);
		}
	}
}