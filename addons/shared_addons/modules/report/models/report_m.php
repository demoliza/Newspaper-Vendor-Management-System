<?php defined('BASEPATH') or exit('No direct script access allowed');
/**
 * @author  PyroCMS Dev Team
 * @package PyroCMS\Core\Modules\report\Models
 */
class Report_m extends MY_Model
{
	protected $_table = 'default_supply';
	protected $agents_table = 'default_agent';
    protected $editions_table = 'default_editions';
    protected $report_table = 'default_report';
    protected $products_table = 'default_product';
    protected $zone_table = 'default_agent_zones';
    protected $coll_table = 'default_collections';

	public function get_all()
	{
		return $this->db
			->select($this->_table.'.id AS id,'.$this->products_table.'.short_title,'.$this->agents_table.'.name,'.$this->zone_table.'.zone,'.$this->editions_table.'.edition_no,'.$this->editions_table.'.vol_no,'.$this->_table.'.type, SUM(`returned`) AS treturned, SUM( `supplied` ) AS tsupplied, SUM(`add_returned`) AS taddreturned, SUM( `s_supplied` ) AS tssupplied, SUM( `discount` ) AS tdiscount, SUM( `total` ) AS tamount, SUM( `paid` ) AS tpaid')
			->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id')
			->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id')
			->join($this->products_table, $this->products_table.'.id = '.$this->_table.'.prod_id')
			->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id')
			->group_by(array($this->_table.".ag_id", $this->_table.".type", $this->_table.".ed_id", $this->_table.".volume")) 
			->order_by($this->_table.'.ag_id', 'ASC')
			->order_by($this->_table.'.edition', 'DESC')
			->order_by($this->_table.'.prod_id', 'ASC')
			->get($this->_table)
			->result();
	}
	
	public function get_total($params = array())
	{
		$this->db->select_sum('o_total', 'ttotal');
		
		$this->db->select_sum('paid', 'paidtotal');
		
		$this->db->select_sum('supplied - s_supplied', 'suppliedtotal');
		
		$this->db->select_sum('returned + add_returned', 'returnedtotal');
		
		$this->db->select_sum('discount', 'discounttotal');
		
		$this->db->select_sum('((supplied - s_supplied) - (returned + add_returned))', 'soldtotal');
		
		$this->db->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id');
		
		$this->db->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id');
		
		$this->db->join($this->products_table, $this->products_table.'.id = '.$this->_table.'.prod_id');
		
		$this->db->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id');
		
		
		if (!empty($params))
		{
			$this->db->where($params);
		}

		return $this->db->get($this->_table)->row();
	}

	public function get($id)
	{
		return $this->db
			->select('report.*')
			->where('report.id', $id)
			->get('report')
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
	

	public function count_by($params = array())
	{
		$this->db
			->select($this->_table.'.id AS id,'.$this->products_table.'.short_title,'.$this->agents_table.'.name,'.$this->zone_table.'.zone,'.$this->editions_table.'.edition_no,'.$this->editions_table.'.vol_no,SUM(`returned`) AS treturned, SUM( `supplied` ) AS tsupplied, SUM(`add_returned`) AS taddreturned, SUM( `s_supplied` ) AS tssupplied, SUM( `discount` ) AS tdiscount, SUM( `total` ) AS tamount, SUM( `paid` ) AS tpaid')
			->join($this->agents_table, $this->agents_table.'.id = '.$this->_table.'.ag_id')
			->join($this->editions_table, $this->editions_table.'.id = '.$this->_table.'.ed_id')
			->join($this->products_table, $this->products_table.'.id = '.$this->_table.'.prod_id')
			->join($this->zone_table, $this->zone_table.'.id = '.$this->agents_table.'.zone_id')
			->group_by(array($this->_table.".ag_id", $this->_table.".ed_id", $this->_table.".volume"));
		
			if(!empty($params))
			{
				$this->db->where($params);
			}
			
			$query = $this->db->get($this->_table);
			
			return $query->num_rows();
	}
	
	
	public function get_report_total($idz = array())
	{
		return $this->db
			->select_sum('o_total', 'sumtotal')
			->select_sum('paid', 'paidtotal')
			->where_in('id', $idz)
			->get('supply')
			->row();
	}
	
	public function get_collected_debt_data($idz = array())
	{
		
	return $this->db
			->select('*')
			->join($this->supply_table, $this->supply_table.'.id = '.$this->coll_table.'.supply_id')
			->join($this->editions_table, $this->editions_table.'.id = '.$this->supply_table.'.ed_id')
			->join($this->products_table, $this->products_table.'.id = '.$this->editions_table.'.product_id')
			->where_in($this->coll_table.'.supply_id', $idz)
			->where('c_type', 'd')
			->get($this->coll_table)
			->result();
	}
	
	public function get_debt_collected_total($idz = array())
	{
		return $this->db
			->select_sum('amount', 'debttotal')
			->where_in('supply_id', $idz)
			->where('c_type', 'd')
			->get('default_collections')
			->row()->debttotal;
	}
	
	public function export($table = '', $type = 'csv', $query = '')
	{	
		//$this->db->limit(100000000000000);
		$query = $this->db->query($query);
		
		$data_array = $query->result_array();

		force_download('LF'.date('Y-m-d').'.'.$type, $this->format->factory($data_array)
			->{'to_'.$type}());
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
	 * Searches report posts based on supplied data array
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
					$this->db->like('report.title', $phrase);
				}
				else
				{
					$this->db->or_like('report.title', $phrase);
				}

				$this->db->or_like('report.body', $phrase);
				$this->db->or_like('report.intro', $phrase);
				$this->db->or_like('profiles.display_title', $phrase);
				$counter++;
			}
		}

		return $this->get_all();
	}

}