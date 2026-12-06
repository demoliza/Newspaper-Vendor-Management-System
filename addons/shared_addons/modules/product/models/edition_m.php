<?php defined('BASEPATH') or exit('No direct script access allowed');
/**
 * Categories model
 *
 * @author  Phil Sturgeon
 * @author  PyroCMS Dev Team
 * @package PyroCMS\Core\Modules\agent\Models
 */
class Edition_m extends MY_Model
{
	protected $_table = 'editions';
	/**
	 * Insert a new category into the database
	 *
	 * @param array $input The data to insert
	 * @param bool  $skip_validation
	 *
	 * @return string
	 */
	public function insert($input = array(), $skip_validation = false)
	{
		parent::insert(array(
			'zone' => $input['zone']
		));

		return $input['zone'];
	}

	/**
	 * Update an existing category
	 *
	 * @param int   $id    The ID of the category
	 * @param array $input The data to update
	 * @param bool  $skip_validation
	 *
	 * @return bool
	 */
	public function update($id, $input, $skip_validation = false)
	{
		return parent::update($id, array(
			'zone' => $input['zone'],
		));
	}

	/**
	 * Callback method for validating the name
	 *
	 * @param string $name The name to validate
	 * @param int    $id    The id to check
	 *
	 * @return mixed
	 */
	public function check_title($name = '', $id = 0)
	{
		return (bool)$this->db->where('zone', $name)
			->where('id != ', $id)
			->from('agent_zones')
			->count_all_results();
	}


	/**
	 * Insert a new category into the database via ajax
	 *
	 * @param array $input The data to insert
	 *
	 * @return int
	 */
	public function insert_ajax($input = array())
	{
		return parent::insert(array(
			'zone' => $input['zone'],
			//is something wrong with convert_accented_characters?
			//'slug'=>url_name(strtolower(convert_accented_characters($input['name'])))
		));
	}
	
	public function get_volumes($id)
	{
		$this->db->distinct();

		$this->db->select('vol_no');

		$this->db->where('product_id', $id);
		
		$this->db->order_by('vol_no', 'DESC');
		
		$this->db->limit(10);

		$query = $this->db->get($this->_table);

		return $query->result_array();
	}
	
	public function check_exists($field, $value = '', $id = 0)
	{
		if (is_array($field))
		{
			$params = $field;
			$id = $value;
		}
		else
		{
			$params[$field] = $value;
		}
		$params['id !='] = (int)$id;

		return parent::count_by($params) == 0;
	}
}