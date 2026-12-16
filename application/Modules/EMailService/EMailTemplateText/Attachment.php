<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */
namespace JetApplicationModule\EMailService;

use Jet\DataModel;
use Jet\DataModel_Definition;
use Jet\DataModel_IDController_AutoIncrement;
use Jet\DataModel_Related_1toN;
use Jet\EMail_Template_Text_Attachment_Interface;
use JetApplication\Application_Service_General;
use JetApplication\Application_Service_General_FileManager_File;

#[DataModel_Definition(
	name: 'email_template_text_attachments',
	database_table_name: 'email_templates_attachments',
	id_controller_class: DataModel_IDController_AutoIncrement::class,
	id_controller_options: [
		'id_property_name' => 'id'
	],
	parent_model_class: EMailTemplateText::class
)]
class EMailTemplateText_Attachment extends DataModel_Related_1toN implements EMail_Template_Text_Attachment_Interface
{
	#[DataModel_Definition(
		type: DataModel::TYPE_ID_AUTOINCREMENT,
		is_id: true,
		related_to: 'main.id',
		do_not_export: true
	)]
	protected int $template_id = 0;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_ID_AUTOINCREMENT,
		is_id: true
	)]
	protected int $id = 0;
	
	#[DataModel_Definition(
		type: DataModel::TYPE_ID
	)]
	protected string $file_id = '';
	
	protected null|Application_Service_General_FileManager_File|false $_file = null;
	
	public function getArrayKeyValue(): string
	{
		return $this->file_id;
	}
	
	public function getId(): int
	{
		return $this->id;
	}
	
	
	
	public function getTemplateId(): int
	{
		return $this->template_id;
	}
	
	public function setTemplateId( string|int $template_id ): void
	{
		$this->template_id = (int)$template_id;
	}
	
	public function getFileId(): string
	{
		return $this->file_id;
	}
	
	public function setFileId( string $file_id ): void
	{
		$this->file_id = $file_id;
	}
	
	
	
	public function getFile() : ?Application_Service_General_FileManager_File
	{
		if($this->_file===null) {
			$this->_file = Application_Service_General::FileManager()->getFile( $this->file_id );
			$this->_file = $this->_file ? : false;
		}
		
		return $this->_file?:null;
	}
	
	public function getFilePath(): string
	{
		return $this->getFile()?->getFilePath()??'';
	}
	
	public function getURI() : string
	{
		return $this->getFile()?->getURI()??'';
	}
	
	public function getFileName(): string
	{
		return $this->getFile()?->getFileName()??'';
	}
	
	public function getFileSize(): int
	{
		return $this->getFile()?->getFileSize()??0;
	}
	
	public function getFileMimeType(): string
	{
		return $this->getFile()?->getFileMimeType()??'';
	}
}