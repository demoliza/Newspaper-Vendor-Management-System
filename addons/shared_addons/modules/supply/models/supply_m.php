<?php defined('BASEPATH') or exit('No direct script access allowed');
/**
 * @author  PyroCMS Dev Team
 * @package PyroCMS\Core\Modules\supply\Models
 */
class Supply_m extends MY_Model
{
	protected $_table = 'default_supply';
	protected $agents_table = 'default_agent';
    protected $editions_table = 'default_editions';
    protected $products_table = 'default_product';
    protected $zone_table = 'default_agent_zones';

	public function get_all()
	{
		$this->db->select($this->_table.'.*,'.$this->_table.'.id AS id');
		
		$this->db->select($this->agents_table.'.id AS aid,'.$this->agents_table.'.name,'.$this->agents_table.'.agent_code');
		
		$this->db->select($this->editions_table.'.id AS eid,'.$this->editions_table.'.edition_no,'.$this->editions_table.'.vol_no');
		
		$this->db->select($this->products_table.'.id AS pid,'.$this->products_table.'.short_title,'.$this->products_table.'.product_price');
		
		$this->db->select($this->zone_table.'.zone');
		
		$this->db->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id');
		$this->db->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id');
		$this->db->join($this->products_table, $this->products_table.'.id = '.$this->editions_table.'.product_id');
		
		$this->db->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id');
		
		$this->db->order_by('date_added', 'DESC');
		
		$this->db->order_by('ag_id', 'DESC');
	
		$this->db->order_by('short_title', 'DESC');
		
		$this->db->order_by('vol_no', 'DESC');
		
		
		//$this->db->order_by($this->_table.'.ag_id', 'DESC');
		//$this->db->order_by('short_title', 'asc');
		
		
		
		
		
		
		return $this->db->get('supply')->result();
	}
	
	public function get_total($params)
	{
		$this->db->select_sum('total', 'sumtotal');
		
		$this->db->select_sum('paid', 'paidtotal');
		
		$this->db->select_sum('supplied - s_supplied', 'sumsupplied');
		
		$this->db->select_sum('returned', 'f_unsold');
		
		$this->db->select_sum('discount');
		
		$this->db->select_sum('s_supplied', 'ssupplied');
		
		$this->db->select_sum('add_returned', 's_unsold');
		
		$this->db->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id');
		$this->db->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id');
		$this->db->join($this->products_table, $this->products_table.'.id = '.$this->editions_table.'.product_id');
		
		$this->db->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id'); 
		
		if (!empty($params))
		{
			$this->db->where($params);
		}

		return $this->db->get('supply')->row();
	}

	public function get($id)
	{
		return $this->db
			->select('supply.*')
			->where('supply.id', $id)
			->get('supply')
			->row();
	}

	public function get_by($key = null, $value = null)
	{
		$this->db
			->select('supply.*');

		if (is_array($key))
		{
			$this->db->where($key);
		}
		else
		{
			$this->db->where($key, $value);
		}

		return $this->db->get($this->_table)->row();
	}

	public function get_many_by($params = array())
	{
		if (!empty($params))
		{
			$this->db->where($params);
		}
		
		// Limit the results based on 1 number or 2 (2nd is offset)
		if (isset($params['limit']) && is_array($params['limit']))
		{
			$this->db->limit($params['limit'][0], $params['limit'][1]);
		}
		elseif (isset($params['limit']))
		{
			$this->db->limit($params['limit']);
		}

		return $this->get_all();
	}
	
	public function get_custom_by($params = array())
	{
		if (!empty($params))
		{
			$this->db->where($params);
		}
		
		// Limit the results based on 1 number or 2 (2nd is offset)
		if(isset($params['limit']) && is_array($params['limit']))
		{
			$this->db->limit($params['limit'][0], $params['limit'][1]);
		}
		elseif (isset($params['limit']))
		{
			$this->db->limit($params['limit']);
		}
		
		return $this->db->get('supply')->result();
	}
	

	public function count_by($params = array())
	{
		$this->db->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id');
		$this->db->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id');
		$this->db->join($this->products_table, $this->products_table.'.id = '.$this->editions_table.'.product_id');
		
		$this->db->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id');
		
		if (!empty($params))
		{
			$this->db->where($params);
		}

		return $this->db->count_all_results($this->_table);
	}
	
	public function get_agent_invoice($id = 0)
	{
		$param = array('ag_id'=>$id, 'remitted_status'=>0, 'deleted_status'=>0);
		
	return $this->db
		->select($this->_table.'.*,'.$this->_table.'.id AS id')
		
		->select($this->agents_table.'.id AS aid,'.$this->agents_table.'.name,'.$this->agents_table.'.agent_code')
		
		->select($this->editions_table.'.vol_no,'.$this->editions_table.'.edition_no')
		
		->select($this->products_table.'.short_title')
		
		->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id')
		->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id')
		->join($this->products_table, $this->products_table.'.id = '.$this->editions_table.'.product_id')
		->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id')
		->where($param)
		->order_by('short_title')
			->get($this->_table)
			->result();
	}
	
	public function get_agent_debt_data($id = 0)
	{
		$param = array('ag_id'=>$id, 'remitted_status'=>1, 'deleted_status'=>0);
		$where = "o_total > paid";
		
	return $this->db
			->select('id')
			->where($param)
			->where($where)
			->get($this->_table)
			->result();
	}
	
	public function get_debts_data_print($ids = array())
	{	
		$where = "o_total > paid";
		$params = array('deleted_status'=>0);
		
		$this->db->select($this->_table.'.*,'.$this->_table.'.id AS id');
		
		$this->db->select($this->agents_table.'.id AS aid,'.$this->agents_table.'.name,'.$this->agents_table.'.agent_code');
		
		$this->db->select($this->editions_table.'.id AS eid,'.$this->editions_table.'.edition_no,'.$this->editions_table.'.vol_no');
		
		$this->db->select($this->products_table.'.id AS pid,'.$this->products_table.'.short_title,'.$this->products_table.'.product_price');
		
		$this->db->select($this->zone_table.'.zone');
		
		$this->db->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id');
		$this->db->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id');
		$this->db->join($this->products_table, $this->products_table.'.id = '.$this->editions_table.'.product_id');
		
		$this->db->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id'); 
		
		$this->db->where($where);
		$this->db->where($params);
		
		if (!empty($ids))
		{
			$this->db->where_in('supply.id', $ids);
		}
		
		return $this->db->get($this->_table)->result();
	}
	
	public function get_debts_data($params = array())
	{
		$where = "o_total > paid";
		$params['deleted_status'] = 0;
		
		$this->db->select($this->_table.'.*,'.$this->_table.'.id AS id');
		
		$this->db->select($this->agents_table.'.id AS aid,'.$this->agents_table.'.name,'.$this->agents_table.'.agent_code');
		
		$this->db->select($this->editions_table.'.id AS eid,'.$this->editions_table.'.edition_no,'.$this->editions_table.'.vol_no');
		
		$this->db->select($this->products_table.'.id AS pid,'.$this->products_table.'.short_title,'.$this->products_table.'.product_price');
		
		$this->db->select($this->zone_table.'.zone');
		
		$this->db->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id');
		$this->db->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id');
		$this->db->join($this->products_table, $this->products_table.'.id = '.$this->editions_table.'.product_id');
		
		$this->db->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id'); 
		
		$this->db->order_by('date_added', 'DESC');
		
		$this->db->order_by('ag_id', 'DESC');
	
		$this->db->order_by('short_title', 'DESC');
		
		$this->db->order_by('vol_no', 'DESC');
		
		$this->db->where($where);
		
		if (!empty($params))
		{
			$this->db->where($params);
		}
		
		return $this->db->get($this->_table)->result();
	}
	
	public function debtors_count_by($params = array())
	{
		$where = "o_total > paid";
		$params['deleted_status'] = 0;
		
		$this->db->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id');
		$this->db->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id');
		$this->db->join($this->products_table, $this->products_table.'.id = '.$this->editions_table.'.product_id');
		
		$this->db->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id');
		
		$this->db->where($where);
		
		if (!empty($params))
		{
				$this->db->where($params);
		}
		
		return $this->db->count_all_results($this->_table);
	}
	
	public function get_agent_invoice_total($idz = array())
	{
		return $this->db
			->select_sum('o_total', 'sumtotal')
			->where_in('id', $idz)
			->get($this->_table)
			->row()->sumtotal;
	}
	
	public function get_agent_debt_total($id = 0)
	{
		$param = array('ag_id'=>$id, 'remitted_status'=>1, 'deleted_status'=>0);
		$where = "o_total > paid";
		
		return $this->db
			->select_sum('o_total - paid', 'debttotal')
			->where($param)
			->where($where)
			->get($this->_table)
			->row()->debttotal;
	}
	
	public function get_agent_debt_total_print($ids = array())
	{
		$params = array('deleted_status'=>0);
		
		return $this->db
			->select_sum('o_total - paid', 'debttotal')
			->where($params)
			->where_in('id', $ids)
			->get($this->_table)
			->row()->debttotal;
	}
	
	public function get_debts_total($params = array())
	{	
		$where = "o_total > paid";
		
		$this->db->select_sum('o_total - paid', 'debttotal');
		
		$this->db->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id');
		$this->db->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id');
		$this->db->join($this->products_table, $this->products_table.'.id = '.$this->editions_table.'.product_id');
		
		$this->db->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id'); 
		
		$this->db->where($where);
		
		if (!empty($params))
		{
			$this->db->where($params);
		}

		return $this->db->get($this->_table)->row();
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

	/**
	 * Searches supply posts based on supplied data array
	 *
	 * @param $data array
	 *
	 * @return array
	 */
	public function search($data = array())
	{
		if (array_key_exists('category_id', $data))
		{
			$this->db->where('category_id', $data['category_id']);
		}

		if (array_key_exists('status', $data))
		{
			$this->db->where('status', $data['status']);
		}

		if (array_key_exists('keywords', $data))
		{
			$matches = array();
			if (strstr($data['keywords'], '%'))
			{
				preg_match_all('/%.*?%/i', $data['keywords'], $matches);
			}

			if ( ! empty($matches[0]))
			{
				foreach ($matches[0] as $match)
				{
					$phrases[] = str_replace('%', '', $match);
				}
			}
			else
			{
				$temp_phrases = explode(' ', $data['keywords']);
				foreach ($temp_phrases as $phrase)
				{
					$phrases[] = str_replace('%', '', $phrase);
				}
			}

			$counter = 0;
			foreach ($phrases as $phrase)
			{
				if ($counter == 0)
				{
					$this->db->like('supply.title', $phrase);
				}
				else
				{
					$this->db->or_like('supply.title', $phrase);
				}

				$this->db->or_like('supply.body', $phrase);
				$this->db->or_like('supply.intro', $phrase);
				$this->db->or_like('profiles.display_title', $phrase);
				$counter++;
			}
		}

		return $this->get_all();
	}

}