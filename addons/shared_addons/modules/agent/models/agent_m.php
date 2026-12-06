<?php defined('BASEPATH') or exit('No direct script access allowed');
/**
 * @author  PyroCMS Dev Team
 * @package PyroCMS\Core\Modules\agent\Models
 */
class Agent_m extends MY_Model
{
	protected $_table = 'agent';

	public function get_all()
	{
		$this->db
			->select('agent.*, agent.id AS id, agent_zones.zone')
			->join('agent_zones', 'agent.zone_id = agent_zones.id')
			->order_by('name', 'DESC');

		return $this->db->get('agent')->result();
	}
	
	public function get_agents()
	{
		$this->db
			->select('agent.*, agent.id AS id, agent_zones.zone')
			->join('agent_zones', 'agent.zone_id = agent_zones.id')
			->order_by('name', 'DESC');

		return $this->db->get('agent')->result();
	}
	
	public function get_agent($id = 0)
	{
		$this->db
			->select('agent.*, agent.id AS id, agent_zones.zone')
			->join('agent_zones', 'agent.zone_id = agent_zones.id', 'left')
			->where('agent.id', $id);

		return $this->db->get('agent')->row();
	}

	public function get($id)
	{
		return $this->db
			->select('agent.*, agent.id AS id,')
			->where('agent.id', $id)
			->get('agent')
			->row();
	}

	public function get_custom_by($params = array())
	{	
			if (!empty($params))
			{
				$this->db->where($params);
			}
		
		return $this->get_all();
	}
	
	public function get_by($key = null, $value = null)
	{
		$this->db
			->select('agent.*, agent.id AS id');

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
		if ( ! empty($params['category']))
		{
			if (is_numeric($params['category']))
			{
				$this->db->where('agent_zones.id', $params['category']);
			}
			else
			{
				$this->db->where('agent_zones.zone', $params['category']);
			}
		}

	

		if ( ! empty($params['keywords']))
		{
			$this->db
				->like('agent.name', trim($params['keywords']))
				->or_like('agent.agent_code', trim($params['keywords']));
		}

		// Is a status set?
		if ( ! empty($params['status']))
		{
			// If it's all, then show whatever the status
			if ($params['status'] != 'all')
			{
				// Otherwise, show only the specific status
				$this->db->where('status', $params['status']);
			}
		}

		// Nothing mentioned, show live only (general frontend stuff)
		else
		{
			$this->db->where('status', 'live');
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
		$this->db->join('agent_zones', 'agent.zone_id = agent_zones.id', 'left');

		if ( ! empty($params['category']))
		{
			if (is_numeric($params['category']))
			{
				$this->db->where('agent_zones.id', $params['category']);
			}
			else
			{
				$this->db->where('agent_zones.name', $params['category']);
			}
		}

		

		if ( ! empty($params['keywords']))
		{
			$this->db
				->like('agent.name', trim($params['keywords']))
				->or_like('agent.agent_code', trim($params['keywords']));
		}

		// Is a status set?
		if ( ! empty($params['status']))
		{
			// If it's all, then show whatever the status
			if ($params['status'] != 'all')
			{
				// Otherwise, show only the specific status
				$this->db->where('status', $params['status']);
			}
		}

		// Nothing mentioned, show live only (general frontend stuff)
		else
		{
			$this->db->where('status', 'live');
		}

		return $this->db->count_all_results('agent');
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
	 * Searches agent posts based on supplied data array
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
					$this->db->like('agent.title', $phrase);
				}
				else
				{
					$this->db->or_like('agent.title', $phrase);
				}

				$this->db->or_like('agent.body', $phrase);
				$this->db->or_like('agent.intro', $phrase);
				$this->db->or_like('profiles.display_name', $phrase);
				$counter++;
			}
		}

		return $this->get_all();
	}

}