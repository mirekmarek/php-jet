<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplication;

use Jet\DataModel_Definition;
use Jet\DataModel_Fetch_Instances;
use Jet\Form;

trait Entity_Trait
{
	#[DataModel_Definition(
		is_id: true
	)]
	protected string $id = '';
	
	
	protected ?Form $_form_add = null;
	
	protected ?Form $_form_edit = null;
	
	public static function get( string|int $id ): static|null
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
	
	public function getEditForm(): Form
	{
		if( $this->_form_edit === null ) {
			$this->_form_edit = $this->createForm('article_edit');
		}
		
		return $this->_form_edit;
	}
	
	public function catchEditForm(): bool
	{
		return $this->getEditForm()->catch();
	}
	
	public function getAddForm(): Form
	{
		if( !$this->_form_add ) {
			$this->_form_add = $this->createForm('article_add');
		}
		
		return $this->_form_add;
	}
	
	public function catchAddForm(): bool
	{
		return $this->getAddForm()->catch();
	}
	
	
	public function getId(): string
	{
		return $this->id;
	}
	
}