<?php

/**
 * Base Model which using DynaModelTrait
 * Give it Relationship Feature built in
 */

namespace StieTotalWin\DynaModel\Models;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Validation\ValidationInterface;
use CodeIgniter\Model;
use StieTotalWin\DynaModel\Models\DynaModelTrait;

/**
 * DynaModel - BaseModel that use DynaModelTrait
 *
 * @package StieTotalWin\DynaModel
 */
class DynaModel extends Model
{
	use DynaModelTrait;

	/**
	 * Overide Model constructor, to initialize the model
	 *
	 * @param \CodeIgniter\Database\ConnectionInterface<mixed, mixed>|null $db
	 * @param \CodeIgniter\Validation\ValidationInterface|null             $validation
	 *
	 * @return void
	 */
	public function __construct(
		?ConnectionInterface $db = null,
		?ValidationInterface $validation = null,
	)
	{
		parent::__construct($db, $validation);

		if (! empty($this->table))
		{
			$this->_initialize($this->table);
		}
	}
}
