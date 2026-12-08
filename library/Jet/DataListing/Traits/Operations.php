<?php
/**
 *
 * @copyright Copyright (c) Miroslav Marek <mirek.marek@web-jet.cz>
 * @license http://www.php-jet.net/license/license.txt
 * @author Miroslav Marek <mirek.marek@web-jet.cz>
 */

namespace Jet;

/**
 *
 */
trait DataListing_Traits_Operations
{
	/**
	 * @var DataListing_Operation[]
	 */
	protected array $operations = [];
	
	/**
	 * @return DataListing_Operation[]
	 */
	public function getOperations( bool $only_those_that_can_be_handled=false  ) : array
	{
		if(!$only_those_that_can_be_handled) {
			return $this->operations;
		}
		
		$operations = [];
		foreach($this->operations as $k=>$operation) {
			if($operation->canBeHandled()) {
				$operations[$k] = $operation;
			}
		}
		return $operations;
	}
	
	public function addOperation( DataListing_Operation $operation ) : void
	{
		$this->operations[$operation->getKey()] = $operation;
		$operation->setListing( $this );
	}
	
	public function operationExists( string $operation ) : bool
	{
		return isset( $this->operations[$operation] );
	}
	
	public function operation( string $operation ) : DataListing_Operation
	{
		return $this->operations[$operation];
	}
	
	public function performOperations() : void
	{
		foreach($this->getOperations( true ) as $operation) {
			if($operation->preparePerform()) {
				$operation->perform();
				Http_Headers::reload();
			}
		}
	}
}
