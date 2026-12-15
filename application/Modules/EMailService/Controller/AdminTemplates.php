<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\EMailService;

use http\Exception\RuntimeException;
use Jet\Application;
use Jet\DataListing;
use Jet\EMail_Template;
use Jet\Http_Headers;
use Jet\Http_Request;
use Jet\Mailing;
use Jet\MVC_Controller_Router_CRUD;
use Jet\MVC_Layout;
use Jet\Tr;
use Jet\UI_messages;
use JetApplication\Admin_CRUD_Controller;
use JetApplication\Entity_Interface;

class Controller_AdminTemplates extends Admin_CRUD_Controller
{
	
	protected string $view_scripts_relative_dir = 'templates/';
	
	protected string $updated_log_event = 'email_template_updated';
	protected string $updated_log_message = 'e-mail template updated';
	protected string $updated_ui_message = 'e-mail template <b>%TITLE%</b> has been updated';
	
	protected string $edit_navigation_title = 'e-mail template edit <b>%TITLE%</b>';
	protected string $view_navigation_title = 'e-mail template detail <b>%TITLE%</b>';
	
	protected array $action_to_ACL_map = [
		'add'                   => false,
		'delete'                => false,
		'listing'               => Main::ACTION_GET_TEMPLATE,
		'view'                  => Main::ACTION_GET_TEMPLATE,
		'send_test_email'       => Main::ACTION_GET_TEMPLATE,
		'email_preview'         => Main::ACTION_GET_TEMPLATE,
		'download_message_file' => Main::ACTION_GET_TEMPLATE,
		'edit'                  => Main::ACTION_UPDATE_TEMPLATE,
		'add_attachement'       => Main::ACTION_UPDATE_TEMPLATE,
		'delete_attachement'    => Main::ACTION_UPDATE_TEMPLATE,
	];

	
	
	protected function listingFactory(): DataListing
	{
		return new EMailTemplateText_Listing();
	}
	
	public function getControllerRouter(): MVC_Controller_Router_CRUD
	{
		EMail_Template::installAllTemplates();
		
		if(!$this->router) {
			$this->router = parent::getControllerRouter();
			
			$this->router->addItemAction('send_test_email');
			$this->router->addItemAction('email_preview');
			$this->router->addItemAction('download_message_file');
			$this->router->addItemAction('add_attachement');
			$this->router->addItemAction('delete_attachement');
		}
		return $this->router;
	}

	
	protected function newItemFactory(): Entity_Interface
	{
		throw new RuntimeException('Manual creation is not allowed');
	}
	
	protected function itemGetter( int|string $id ): ?Entity_Interface
	{
		return EMailTemplateText::get( (string)$id );
	}
	
	public function add_attachement_Action() : void
	{
		/** @var EMailTemplateText $item */
		$item = $this->item;
		$item->addAttachement( Http_Request::GET()->getString('file') );
		
		$this->logAndConfirmItemUpdated();
		
		Http_Headers::reload(unset_GET_params: ['action', 'file']);
	}
	
	
	public function delete_attachement_Action() : void
	{
		/** @var EMailTemplateText $item */
		$item = $this->item;
		$item->deleteAttachement( Http_Request::GET()->getString('file') );
		
		$this->logAndConfirmItemUpdated();
		
		Http_Headers::reload(unset_GET_params: ['action', 'file']);
	}
	
	
	public function email_preview_Action() : void
	{
		/** @var EMailTemplateText $template_text */
		$template_text = $this->item;
		$test_email = $template_text->createTestEmail();
		
		MVC_Layout::getCurrentLayout()->setScriptName('dialog');
		$this->view->setVar('test_email', $test_email);
		$this->output('templates/email-preview');
		
	}
	
	public function send_test_email_Action() : void
	{
		/** @var EMailTemplateText $template_text */
		$template_text = $this->item;
		$test_email = $template_text->createTestEmail();
		
		
		$email = Http_Request::GET()->getString('email');
		
		
		$test_email->setTo($email);
		$test_email->send();
		
		UI_messages::success(
			Tr::_('Test e-mail has been sent to %email%', ['email'=>$email])
		);
		
		Http_Headers::reload(unset_GET_params: [
			'action', 'email'
		]);
	}
	
	public function download_message_file_Action() : void
	{
		/** @var EMailTemplateText $template_text */
		$template_text = $this->item;
		$test_email = $template_text->createTestEmail();
		
		
		$message = '';
		$header = '';
		
		$test_email->parseImages();
		
		Mailing::getBackend()->prepareMessage( $test_email, $message, $header );
		
		$eml = $header."\n".$message;
		
		Http_Headers::sendDownloadFileHeaders(
			file_name: 'test.eml',
			file_mime: 'message/rfc822',
			file_size: strlen($eml),
			force_download: true
		);
		
		echo $eml;
		
		Application::end();
	}
}
