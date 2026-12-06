<?php defined('BASEPATH') or exit('No direct script access allowed');
/**
 *
 * @author  PyroCMS Dev Team
 * @package PyroCMS\Core\Modules\supply\Controllers
 */
class Admin extends Admin_Controller
{
	/** @var string The current active section */
	protected $section = 'posts';

	/** @var array The validation rules */
	protected $validation_rules = array(
		
	);

	/**
	 * Every time this controller controller is called should:
	 * - load the supply and supply_categories models
	 * - load the keywords and form validation libraries
	 * - set the hours, minutes and categories template variables.
	 */
	public function __construct()
	{
		parent::__construct();

		$this->load->model(array('supply_m', 'agent/agent_m', 'product/product_m', 'product/edition_m','agent/agent_zones_m'));
		$this->lang->load(array('supply'));

		$this->load->library(array('form_validation'));
		
		$booking_users = array(5);
		$credit_users = array(4,10);
		//echo $this->current_user->group;exit;
		
		if($this->current_user->agent_type == 'booking')
		{
			$agents_where = array('agent_type' => 'booking');
		}
		elseif($this->current_user->agent_type == 'credit')
		{
			$agents_where = array('agent_type' => 'credit');
		}
		else
		{
			$agents_where = array();
		}
		
		$_agents = array();
		
		if ($agents = $this->agent_m->get_custom_by($agents_where))
		{
			foreach ($agents as $ag)
			{
				$_agents[$ag->id] = $ag->name.'--['.$ag->agent_code.']'.'--['.$ag->zone.']';
			}
		}
		
		$_zones = array();
		if ($zones = $this->agent_zones_m->order_by('zone')->get_all())
		{
			foreach ($zones as $zone)
			{
				$_zones[$zone->id] = $zone->zone;
			}
		}
		
		$_products = array();
		if ($products = $this->product_m->select('id, short_title')->get_all())
		{
			foreach ($products as $p)
			{
				$_products[$p->id] = $p->short_title;
			}
		}
		
		$this->template
			->set('agents', $_agents)
			->set('products', $_products)
			->set('zones', $_zones)
			->append_css('module::supply.css');
	}

	/**
	 * Show all created supply posts
	 */
	public function index()
	{
		//set the base/default where clause
		$base_where = array();
		$base_where['deleted_status'] = 0;
		
		if($this->current_user->group == 'admin')
		{
			unset($base_where['deleted_status']);
		}
		
		if($this->current_user->agent_type == 'booking')
		{
			$base_where['agent_type'] = 'booking';
		}
		elseif($this->current_user->agent_type == 'credit')
		{
			$base_where['agent_type'] = 'credit';
		}

		if ($this->input->post('agent'))
		{
			$base_where['agent.id'] = $this->input->post('agent');
		}
		
		if ($this->input->post('zone'))
		{
			$base_where['agent_zones.id'] = $this->input->post('zone');
		}

		if ($this->input->post('product'))
		{
			$base_where['product.id'] = $this->input->post('product');
		}
		
		if ($this->input->post('volume'))
		{
			$base_where['editions.vol_no'] = $this->input->post('volume');
		}
		
		if ($this->input->post('type'))
		{
			$base_where['supply.type'] = $this->input->post('type');
		}
		
		if ($this->input->post('edition'))
		{
			$base_where['editions.edition_no'] = $this->input->post('edition');
		}
		
		if ($this->input->post('date'))
		{
			$base_where['date'] = $this->input->post('date');
		}
		
		if ($this->input->post('date_managed'))
		{
			$base_where['suppy_last_edit'] = $this->input->post('date_managed');
		}
		
		if ($this->input->post('deleted'))
		{
			$base_where['deleted_status'] = $this->input->post('deleted');
		}

		// Create pagination links
		$total_rows = $this->supply_m->count_by($base_where);
		
		$pagination = create_pagination('admin/supply/index', $total_rows);
		
		// Using this data, get the relevant results
		$supply = $this->supply_m
			->limit($pagination['limit'], $pagination['offset'])
			->get_many_by($base_where);
			
		$sumtotals = $this->supply_m->get_total($base_where);

		//do we need to unset the layout because the request is ajax?
		$this->input->is_ajax_request() and $this->template->set_layout(false);

		$this->template
			->title($this->module_details['name'])
			->append_js('admin/filter.js')
			->set_partial('filters', 'admin/partials/filters')
			->set('pagination', $pagination)
			->set('sumtotal', $sumtotals)
			->set('supply', $supply);

		$this->input->is_ajax_request()
			? $this->template->build('admin/tables/posts')
			: $this->template->build('admin/index');

	}

	/**
	 * Create credit supply
	 */
	public function create_credit()
	{
		role_or_die('supply', 'add_supply');
		
		/** @var array The validation rules */
		$rules = array(
			array(
			'field' => 'agent',
			'label' => 'Agent',
			'rules' => 'trim|required|numeric'
		),
		array(
			'field' => 'product',
			'label' => 'Product',
			'rules' => 'trim|required|numeric'
		),
		array(
			'field' => 'volume',
			'label' => 'Product Volume',
			'rules' => 'trim|required|numeric'
		));

		$post = new stdClass();
		
		$created_on = time();
		// Set our validation rules
		$this->form_validation->set_rules($rules);
		
		if ($this->form_validation->run())
		{
			$post_data = $this->input->post();
			
			$product_price = $this->product_m->get($post_data['product'])->product_price;
			
			$data = array();
			
			for($i = 1; $i<=7; $i++)
			{
				if(!empty($post_data['e'.$i]))
				{
				$this->db->cache_on();
				
				$edition_id = $this->edition_m->get_by(array('vol_no'=>$post_data['volume'], 'edition_no'=>$post_data['e'.$i], 'product_id'=>$post_data['product']))->id;
				
				$this->db->cache_off();
				
				//This line is an hack for temporary price change
				/*if($post_data['product'] == 1 && $post_data['e'.$i] >= 200 &&  $post_data['volume'] >= 25)
				{
					$product_price = 65;
				}
				elseif($post_data['product'] == 2 && $post_data['e'.$i] >= 6 &&  $post_data['volume'] >= 14)
				{
					$product_price = 65;
				}*/
				
					$data[] = array(
					'ag_id' => $post_data['agent'],
					'prod_id' => $post_data['product'],
					'ed_id' => $edition_id,
					'edition' => $post_data['e'.$i],
					'volume' => $post_data['volume'],
					'unit_price' => $product_price,
					'supplied' => $post_data['q'.$i],
					'total' => $post_data['q'.$i] * $product_price,
					'o_total' => $post_data['q'.$i] * $product_price,
					'type' => 'credit',
					'additional_status' => isset($post_data['additional_status']) ? 1 : 0,
					'created' => date('Y-m-d H:i:s', $created_on),
					'date' => date('Y-m-d', $created_on),
					'created_by' => $this->current_user->id
					);
				}
			}
			
			if ($id = $this->db->insert_batch('default_supply', $data))
			{
				//$this->pyrocache->delete_all('supply_m');
				
				$this->session->set_flashdata('success', 'Supply added successfully');

			}
			else
			{
				$this->session->set_flashdata('error', 'Supply error, please try again.');
			}

			// Redirect back to the form
			redirect('admin/supply/create_credit');
		}
		else
		{
			// Go through all the known fields and get the post values
			$post = new stdClass;
			foreach ($rules as $key => $field)
			{
				$post->$field['field'] = set_value($field['field']);
			}
		}

		$this->template
			->title($this->module_details['name'], lang('supply:create_title'))
			->append_js('jquery/jquery.tagsinput.js')
			->append_js('module::supply_form.js')
			->append_js('module::validate/dist/jquery.validate.min.js')
			->append_css('jquery/jquery.tagsinput.css')
			->set('post', $post)
			->build('admin/form_credit');
	}
	
	/**
	 * Create booking supply
	 */
	public function create_booking()
	{
		role_or_die('supply', 'add_supply');
		
		/** @var array The validation rules */
		$rules = array(
			array(
			'field' => 'agent',
			'label' => 'Agent',
			'rules' => 'trim|required|numeric'
		),
		array(
			'field' => 'product',
			'label' => 'Product',
			'rules' => 'trim|required|numeric'
		),
		array(
			'field' => 'volume',
			'label' => 'Product Volume',
			'rules' => 'trim|required|numeric'
		));

		$post = new stdClass();
		
		$created_on = time();
		// Set our validation rules
		$this->form_validation->set_rules($rules);
		
		if ($this->form_validation->run())
		{
			$post_data = $this->input->post();
			$product_price = $this->product_m->get($post_data['product'])->product_price;
			$data = array();
			
			for($i = 1; $i<=7; $i++)
			{
				if(!empty($post_data['e'.$i]))
				{
				$this->db->cache_on();
				$edition_id = $this->edition_m->get_by(array('vol_no'=>$post_data['volume'], 'edition_no'=>$post_data['e'.$i], 'product_id'=>$post_data['product']))->id;
				$this->db->cache_off();
				
				//This line is an hack for temporary price change
				/*if($post_data['product'] == 1 && $post_data['e'.$i] >= 200 &&  $post_data['volume'] >= 25)
				{
					$product_price = 65;
				}
				elseif($post_data['product'] == 2 && $post_data['e'.$i] >= 6 &&  $post_data['volume'] >= 14)
				{
					$product_price = 65;
				}*/
				
					$data[] = array(
					'ag_id' => $post_data['agent'],
					'prod_id' => $post_data['product'],
					'ed_id' => $edition_id,
					'edition' => $post_data['e'.$i],
					'volume' => $post_data['volume'],
					'unit_price' => $product_price,
					'supplied' => $post_data['q'.$i],
					'total' => ($post_data['q'.$i] - ($post_data['d'.$i] ? $post_data['d'.$i] : 0)) * $product_price,
					'o_total' => ($post_data['q'.$i] - ($post_data['d'.$i] ? $post_data['d'.$i] : 0)) * $product_price,
					'discount' => $post_data['d'.$i] ? $post_data['d'.$i] : 0,
					'type' => 'booking',
					'additional_status' => isset($post_data['additional_status']) ? 1 : 0,
					'created' => date('Y-m-d H:i:s', $created_on),
					'date' => date('Y-m-d', $created_on),
					'created_by' => $this->current_user->id
					);
				}
			}
			
			if ($id = $this->db->insert_batch('default_supply', $data))
			{
				//$this->pyrocache->delete_all('supply_m');
				
				$this->session->set_flashdata('success', 'Supply added successfully');

			}
			else
			{
				$this->session->set_flashdata('error', 'Supply error, please try again.');
			}

			// Redirect back to the form
			redirect('admin/supply/create_booking');
		}
		else
		{
			// Go through all the known fields and get the post values
			$post = new stdClass;
			foreach ($rules as $key => $field)
			{
				$post->$field['field'] = set_value($field['field']);
			}
		}

		$this->template
			->title($this->module_details['name'], lang('supply:create_title'))
			->append_js('jquery/jquery.tagsinput.js')
			->append_js('module::supply_form.js')
			->append_js('module::validate/dist/jquery.validate.min.js')
			->append_css('jquery/jquery.tagsinput.css')
			->set('post', $post)
			->build('admin/form_booking');
	}

	/**
	 * Edit supply post
	 *
	 * @param int $id The ID of the supply post to edit
	 */
	public function edit($id = 0)
	{
		role_or_die('supply', 'edit_supply');
		
		$id or redirect('admin/supply');
		
		$d = new stdClass();
		
		$post = $this->supply_m->get($id);
		
		$d->agent = $this->agent_m->select('name, agent_code')->get($post->ag_id);
		
		$d->product = $this->product_m->select('short_title')->get($post->prod_id);
		
		/** @var array The validation rules */
		$rules = array(
			array(
			'field' => 'supplied',
			'label' => 'Supplied',
			'rules' => 'trim|required|numeric'
		)
		);
		// Merge and set our validation rules
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run())
		{
			$data = array(
			'supplied' => $this->input->post('supplied'),
			'returned' => $this->input->post('returned'),
			's_supplied' => $this->input->post('s_supplied'),
			'discount'=> $this->input->post('discount'),
			'add_returned'=> $this->input->post('add_returned'),
			'type'=> $this->input->post('type')
			);
			
		$dups = $this->get_duplicates($id);
		
		if(isset($_POST['paid']))
		{
			$data['paid'] = $this->input->post('paid');
		}
		
		if($post->returned != $this->input->post('returned')) $data['suppy_last_edit'] = date('Y-m-d');
		
		if($post->add_returned != $this->input->post('add_returned')) $data['suppy_last_edit'] = date('Y-m-d');
		
		if ($update_id = $this->db->update('default_supply', $data, "id = $id"))
		{
		if(!empty($dups)) $this->supply_m->update_many($dups, array('suppy_last_edit'=>date('Y-m-d')));
		
		$post = $this->supply_m->get($id);
		
		if($post->type == 'credit')
		{
		$data['total'] = (($post->supplied - $post->s_supplied) - ($post->returned + $post->add_returned)) * $post->unit_price;
		$data['o_total'] = (($post->supplied - $post->s_supplied) - ($post->returned + $post->add_returned)) * $post->unit_price;
		}
		elseif($post->type == 'booking')
		{
		$data['total'] = ($post->supplied  - $post->discount - $post->s_supplied) * $post->unit_price;
		$data['o_total'] = ($post->supplied  - $post->discount) * $post->unit_price;
		}
		
		$this->db->update('default_supply', $data, "id = $id");
		
				$this->session->set_flashdata('success', 'Edit Successfull');
			
				//echo "<script>setTimeout(parent.$.fn.colorbox.close, 300);</script>";
		}
		else
		{
				$this->session->set_flashdata('error', 'Edit error, try again.');
		}
			
			
			// Redirect back to the form or main page
			($this->input->post('btnAction') == 'save_exit') ? redirect('admin/supply') : redirect('admin/supply/edit/'.$id);
			
		}

		// Go through all the known fields and get the post values
		foreach ($rules as $key => $field)
		{
			if (isset($_POST[$field['field']]))
			{
				$post->$field['field'] = set_value($field['field']);
			}
		}


		$this->template
			->title($this->module_details['name'], 'Editing Supply')
			->set_layout('modal', 'admin')
			->append_js('jquery/jquery.tagsinput.js')
			->append_js('module::supply_form.js')
			->append_css('jquery/jquery.tagsinput.css')
			->append_js('module::validate/dist/jquery.validate.min.js')
			->set('post', $post)
			->build('admin/edit', $d);
	}


	/**
	 * Helper method to determine what to do with selected items from form post
	 */
	public function action()
	{
		switch ($this->input->post('btnAction'))
		{
			case 'delete':
				$this->delete();
				break;

			default:
				redirect('admin/supply');
				break;
		}
	}

	

	/**
	 * Delete Supplies
	 *
	 * @param int $id The ID of the supply post to delete
	 */
	public function delete($id = 0)
	{
		role_or_die('supply', 'delete_supply');

		// Delete one
		$ids = ($id) ? array($id) : $this->input->post('action_to');

		// Go through the array of slugs to delete
		if ( ! empty($ids))
		{
			$post_titles = array();
			$deleted_ids = array();
			foreach ($ids as $id)
			{
				// Get the current page so we can grab the id too
				if ($post = $this->supply_m->get($id))
				{
					if ($this->supply_m->update($id, array('deleted_status'=>1, 'deleted_by'=>$this->current_user->id)))
					{
						// Wipe cache for this model, the content has changed
						$this->pyrocache->delete('supply_m');
						$post_titles[] = $post->id;
						$deleted_ids[] = $id;
					}
				}
			}

			// Fire an event. We've deleted one or more supply posts.
			Events::trigger('post_deleted', $deleted_ids);
		}

		// Some pages have been deleted
		if ( ! empty($post_titles))
		{
			// Only deleting one page
			if (count($post_titles) == 1)
			{
				$this->session->set_flashdata('success', 'Supply deleted successfully');
			}
			// Deleting multiple pages
			else
			{
				$this->session->set_flashdata('success', 'Multiple distribution deleted successfully');
			}
		}
		// For some reason, none of them were deleted
		else
		{
			$this->session->set_flashdata('notice', 'No supply deleted');
		}

		redirect('admin/supply');
	}

	
	
	public function _check_title($title, $id = null)
	{
		$this->form_validation->set_message('_check_title', sprintf(lang('supply:already_exist_error'), lang('global:title')));

		return $this->supply_m->check_exists('title', $title, $id);
	}

	
	public function _check_slug($code, $id = null)
	{
		$this->form_validation->set_message('_check_slug', 'supply code already exist');

		return $this->supply_m->check_exists('supply_code', $code, $id);
	}
	
	
	public function _check_edition($edition_no, $id = null)
	{
		//echo $edition_no.'---'.$id;exit;
		
		$vol_no = $this->input->post('vol_no');
		
		$supply_id = $this->input->post('supply_id');
		//echo $supply_id; exit;
		$this->form_validation->set_message('_check_edition', 'Edition already exist');
		
		$check_data = array(
						'supply_id'=>$supply_id, 
						'vol_no'=>$vol_no, 
						'edition_no'=>$edition_no
						);
						
		return $this->edition_m->check_exists($check_data, $id);
	}
	
	public function product_volumes()
	{
		$options = '';
		$volumes = $this->edition_m->get_volumes($this->input->post('product_id'));
		
		if(!empty($volumes))
		{
			foreach($volumes as $v)
			{
				$options .='<option value="'.$v['vol_no'].'">Vol '.$v['vol_no'].'</option>';
			}
		}
		
		$this->output->set_output($options);
	}
	
	public function search_volumes()
	{
		$options = '<option value="">--Vol.--</option>';
		$volumes = $this->edition_m->get_volumes($this->input->post('product_id'));
		
		if(!empty($volumes))
		{
			foreach($volumes as $v)
			{
				$options .='<option value="'.$v['vol_no'].'">Vol '.$v['vol_no'].'</option>';
			}
		}
		
		$this->output->set_output($options);
	}
	
	public function agent_debt($id = 0)
	{
		$id = $this->input->post('agent_id');
		
		$debt = $this->supply_m->get_agent_debt_total($id);
		
		$this->output->set_output((int)$debt);
	}
	
	public function get_duplicates($id = 0)
	{	
		$supply = $this->supply_m->get($id);
		
		$search_params = array('id !='=>$supply->id, 'prod_id'=>$supply->prod_id, 'ag_id'=>$supply->ag_id, 'ed_id'=>$supply->ed_id, 'volume'=>$supply->volume);
		
		$data = $this->supply_m->select('id')->get_custom_by($search_params);
		
		$ids = array();
		
		if(!empty($data))
		{
			foreach($data as $id)
			{
				$ids[] = $id->id;
			}
		}
		
		return $ids;
	}
	
}
