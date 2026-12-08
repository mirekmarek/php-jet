<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace JetApplicationModule\Admin\DataListingUI;

use Jet\DataListing;
use Jet\DataListing_Column;
use Jet\Form;
use Jet\Form_Field_Hidden;
use Jet\Form_Field_Input;
use Jet\Http_Headers;
use Jet\Http_Request;
use Jet\Tr;
use JetApplication\Application_Service_Admin;


class Schema_Manager
{
	
	
	protected DataListing $listing;
	protected string $listing_class_name;
	
	/**
	 * @var Schema[]
	 */
	protected array|null $list = null;
	
	protected ?Form $add_schema_form = null;
	
	public function __construct( DataListing $listing )
	{
		$this->listing = $listing;
		$this->listing_class_name = get_class( $listing );
	}
	
	
	public function getListing(): DataListing
	{
		return $this->listing;
	}
	
	/**
	 * @return array<int,Schema>
	 */
	public function getList() : array
	{
		if( $this->list===null ) {
			
			$list = Schema::fetchInstances( ['listing_class_name'=>$this->listing_class_name] );
			$list->getQuery()->setOrderBy( ['name'] );
			
			
			if(!count($list)) {
				
				$default = new Schema();
				$default->setListingClassName( $this->listing_class_name );
				$default->setName( Tr::_('Default', dictionary: Application_Service_Admin::DataListingUI()->getModuleManifest()->getName()) );
				$default->setColumnsKeys( $this->getDefaultColumnSchema( $this->listing ) );
				$default->setIsDefault(true);
				$default->save();
				
				$this->list = [$default->getId()=>$default];
			} else {
				$this->list = [];
				
				foreach($list as $schema) {
					$this->list[$schema->getId()] = $schema;
				}
			}
			
		}
		
		
		return $this->list;
	}
	
	public function getDefault() : ?Schema
	{
		$list = $this->getList();
		foreach($list as $schema) {
			if($schema->getIsDefault()) {
				return $schema;
			}
		}
		
		return null;
	}
	
	
	/**
	 * @return array<string>
	 */
	public function getCurrentColumnSchema() : array
	{
		$schema = [];
		$_schema = Http_Request::GET()->getString(Schema::SCHEMA_GET_PARAM);
		if($_schema) {
			$all_cols = $this->listing->getColumns();
			
			$_schema = explode( Schema::COLS_SEPARATOR, $_schema );
			
			foreach($_schema as $col) {
				if(isset($all_cols[$col])) {
					$schema[] = $col;
				}
			}
		}
		
		if(!$schema) {
			return static::getDefault()->getColumnKeys();
		}
		
		return $schema;
	}
	
	public function getSelectedSchemaDefinition() : ?Schema
	{
		$id = Http_Request::GET()->getString(  Schema::SCHEMA_ID_GET_PARAM);
		$list = $this->getList();
		
		return $list[$id]??$this->getDefault();
	}
	
	public function getUrlWithColumn( DataListing_Column $column ) : string
	{
		$curr_schema = $this->getCurrentColumnSchema();
		$key = $column->getKey();
		
		if(!in_array($key, $curr_schema)) {
			$curr_schema[] = $key;
		}
		
		return Http_Request::currentURI([
			Schema::SCHEMA_GET_PARAM => implode(Schema::COLS_SEPARATOR, $curr_schema)
		]);
		
	}
	
	public function getUrlWithoutColumn( DataListing_Column $column ) : string
	{
		$curr_schema = $this->getCurrentColumnSchema();
		$key = $column->getKey();
		
		$schema = [];
		foreach($curr_schema as $cur_key) {
			if($cur_key!=$key) {
				$schema[] = $cur_key;
			}
		}
		
		
		return Http_Request::currentURI([
			Schema::SCHEMA_GET_PARAM => implode(Schema::COLS_SEPARATOR, $schema)
		]);
	}
	
	public function getUpdateSchemaForm() : Form
	{
		return $this->getSelectedSchemaDefinition()->getUpdateSchemaForm();
	}
	
	public function catchUpdateSchemaForm() : bool
	{
		if(!$this->getUpdateSchemaForm()->catch()) {
			return false;
		}
		
		$this->getSelectedSchemaDefinition()->save();
		
		return true;
	}
	
	
	public function getAddSchemaForm() : Form
	{
		if($this->add_schema_form===null) {
			$name = new Form_Field_Input('name', 'Name:');
			$name->setIsRequired(true);
			$name->setErrorMessages([
				Form_Field_Input::ERROR_CODE_EMPTY => 'Please enter name',
			]);
			$cols = new Form_Field_Hidden('cols', '');
			
			$this->add_schema_form = new Form('add_col_schema_form', [
				$name,
				$cols
			]);
			
			
			$this->add_schema_form->setAction( Http_Request::currentURI() );
			$this->add_schema_form->setCustomTranslatorDictionary(
				Application_Service_Admin::DataListingUI()->getModuleManifest()->getName()
			);
			
		}
		
		return $this->add_schema_form;
	}
	
	public function catchAddSchemaForm() : Schema|bool
	{
		$form = $this->getAddSchemaForm();
		if(!$form->catch()) {
			return false;
		}
		
		$new_schema = new Schema();
		$new_schema->setListingClassName( $this->listing_class_name );
		$new_schema->setName( $form->field('name')->getValue() );
		$new_schema->setColumnsKeys( $form->field('cols')->getValue() );
		$new_schema->save();
		
		return $new_schema;
	}
	
	/**
	 * @param DataListing $listing
	 *
	 * @return array<string>
	 */
	protected function getDefaultColumnSchema( DataListing $listing ): array
	{
		$schema = [];
		foreach($listing->getColumns() as $column) {
			if($column->getKey()==Listing_Column_Edit::KEY) {
				continue;
			}
			
			if($column->getIsVisible()) {
				$schema[] = $column->getKey();
			}
		}
		
		return $schema;
	}
	
	
	public function handle() : void
	{
		if( $this->catchAddSchemaForm() ) {
			Http_Headers::reload();
		}
		
		if( $this->getSelectedSchemaDefinition()->catchUpdateSchemaForm()) {
			Http_Headers::reload();
		}
		
		$GET = Http_Request::GET();
		if($GET->exists(Schema::SCHEMA_GET_PARAM)) {
			$this->listing->setParam(Schema::SCHEMA_GET_PARAM, $GET->getString(Schema::SCHEMA_GET_PARAM) );
		}
		if($GET->exists(Schema::SCHEMA_ID_GET_PARAM)) {
			$this->listing->setParam(Schema::SCHEMA_ID_GET_PARAM, $GET->getInt(Schema::SCHEMA_ID_GET_PARAM) );
		}
		
		$schema = $this->getCurrentColumnSchema();
		
		foreach($this->listing->getColumns() as $column) {
			if($column->isMandatory()) {
				continue;
			}
			
			$column->setIsVisible( in_array($column->getKey(), $schema) );
		}
		
		$i = 0;
		foreach($schema as $column_key) {
			$column = $this->listing->getColumns()[$column_key]??null;
			$column?->setIndex( $i );
			$i++;
		}
	}
	
}

