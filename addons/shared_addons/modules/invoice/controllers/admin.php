<?php defined('BASEPATH') or exit('No direct script access allowed');
/**
 *
 * @author  PyroCMS Dev Team
 * @package PyroCMS\Core\Modules\invoice\Controllers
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
	 * - load the invoice and invoice_categories models
	 * - load the keywords and form validation libraries
	 * - set the hours, minutes and categories template variables.
	 */
	public function __construct()
	{
		parent::__construct();

		$this->load->model(array('invoice_m', 'agent/agent_m', 'product/product_m', 'product/edition_m'));
		$this->lang->load(array('invoice'));

		$this->load->library(array('form_validation'));
		
		$this->booking_users = array(6);
		$this->credit_users = array(3);
		
		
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
		
		$this->template
			->set('agents', $_agents)
			->append_css('module::invoice.css');
	}

	/**
	 * Show all created invoice posts
	 */
	public function index()
	{
		//set the base/default where clause
		$base_where = array('delete_status'=> 0);
		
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
			$base_where['agent_id'] = $this->input->post('agent');
		}
		
		if ($this->input->post('date'))
		{
			$base_where['invoice.date_created'] = $this->input->post('date');
		}
		
		if ($this->input->post('approval'))
		{
			$base_where['invoice.approved'] = $this->input->post('approval');
		}
		
		if ($this->input->post('deleted'))
		{
			$base_where['delete_status'] = $this->input->post('deleted');
		}

		// Create pagination links
		$total_rows = $this->invoice_m->count_by($base_where);
		$pagination = create_pagination('admin/invoice/index', $total_rows);
		
		// Using this data, get the relevant results
		$invoice = $this->invoice_m
			->order_by('id', 'DESC')
			->limit($pagination['limit'], $pagination['offset'])
			->get_many_by($base_where);
			
		$sumtotal = $this->invoice_m->get_total($base_where);

		//do we need to unset the layout because the request is ajax?
		$this->input->is_ajax_request() and $this->template->set_layout(false);

		$this->template
			->title($this->module_details['name'])
			->append_js('admin/filter.js')
			->set_partial('filters', 'admin/partials/filters')
			->set('pagination', $pagination)
			->set('sumtotal', $sumtotal)
			->set('invoice', $invoice);

		$this->input->is_ajax_request()
			? $this->template->build('admin/tables/posts')
			: $this->template->build('admin/index');
	}
	
	
	/**
	 * Show all cashiers' collection
	 */
	public function cashier()
	{
		$_products = array();
		if ($products = $this->product_m->select('id, short_title')->get_all())
		{
			foreach ($products as $p)
			{
				$_products[$p->id] = $p->short_title;
			}
		}
		
		$_cashier = array();
		if ($users = $this->ion_auth->get_users('cashier'))
		{
			foreach ($users as $u)
			{
				$_cashier[$u->id] = $u->display_name;
			}
				//$_cashier[3] = 'Super Admin';
		}
		$this->load->model('collections_m');
		
		//set the base/default where clause
		$base_where = array();

		if ($this->input->post('agent'))
		{
			$base_where['agent.id'] = $this->input->post('agent');
		}
		
		if($this->current_user->agent_type == 'booking')
		{
			$base_where['agent_type'] = 'booking';
		}
		elseif($this->current_user->agent_type == 'credit')
		{
			$base_where['agent_type'] = 'credit';
		}
		
		if ($this->input->post('product'))
		{
			$base_where['product.id'] = $this->input->post('product');
		}
		
		if ($this->input->post('edition') && !$this->input->post('editionx'))
		{
			$base_where['edition_no'] = $this->input->post('edition');
		}
		
		
		if ($this->input->post('edition') && $this->input->post('editionx'))
		{
			$base_where['edition_no >='] = $this->input->post('edition');
			$base_where['edition_no <='] = $this->input->post('editionx');
		}
		
		
		if ($this->input->post('volume'))
		{
			$base_where['vol_no'] = $this->input->post('volume');
		}
		
		if ($this->input->post('date'))
		{
			$base_where['date_added_x'] = $this->input->post('date');
		}
		
		if ($this->input->post('cashier'))
		{
			$base_where['cashier_id'] = $this->input->post('cashier');
		}
		
		if ($this->input->post('coll_type'))
		{
			$base_where['c_type'] = $this->input->post('coll_type');
		}

		// Create pagination links
		$total_rows = $this->collections_m->count_by($base_where);
		$pagination = create_pagination('admin/invoice/cashier', $total_rows);
		
		// Using this data, get the relevant results
		$collections = $this->collections_m
			->limit($pagination['limit'], $pagination['offset'])
			->get_many_by($base_where);
			
		$sumtotal = $this->collections_m->get_total($base_where);

		//do we need to unset the layout because the request is ajax?
		$this->input->is_ajax_request() and $this->template->set_layout(false);

		$this->template
			->title($this->module_details['name'])
			->append_js('admin/filter.js')
			->set_partial('filters', 'admin/partials/coll_filters')
			->set('pagination', $pagination)
			->set('sumtotal', $sumtotal)
			->set('cashiers', $_cashier)
			->set('products', $_products)
			->set('collections', $collections);

		$this->input->is_ajax_request()
			? $this->template->build('admin/tables/collections')
			: $this->template->build('admin/cashier');

	}
	
	
	/**
	 * Show all debtors
	 */
	public function debtors()
	{	
		$_products = array();
		if ($products = $this->product_m->select('id, short_title')->get_all())
		{
			foreach ($products as $p)
			{
				$_products[$p->id] = $p->short_title;
			}
		}
		
		$this->load->model('supply/supply_m');
		
		//set the base/default where clause
		$base_where = array('supply.deleted_status'=>0);//array('remitted_status'=>1);

		if ($this->input->post('agent'))
		{
			$base_where['agent.id'] = $this->input->post('agent');
		}
		
		if ($this->input->post('product'))
		{
			$base_where['product.id'] = $this->input->post('product');
		}
		
		if ($this->input->post('edition') && !$this->input->post('editionx'))
		{
			$base_where['edition_no'] = $this->input->post('edition');
		}
		
		if ($this->input->post('edition') && $this->input->post('editionx'))
		{
			$base_where['edition_no >='] = $this->input->post('edition');
			$base_where['edition_no <='] = $this->input->post('editionx');
		}
		
		if ($this->input->post('volume'))
		{
			$base_where['vol_no'] = $this->input->post('volume');
		}
		
		if ($this->input->post('type'))
		{
			$base_where['type'] = $this->input->post('type');
		}
		

		// Create pagination links
		$total_rows = $this->supply_m->debtors_count_by($base_where);
		$pagination = create_pagination('admin/invoice/debtors', $total_rows);
		
		// Using this data, get the relevant results
		$debtors = $this->supply_m
			->limit($pagination['limit'], $pagination['offset'])
			->get_debts_data($base_where);
			
		$sumtotal = $this->supply_m->get_debts_total($base_where);

		//do we need to unset the layout because the request is ajax?
		$this->input->is_ajax_request() and $this->template->set_layout(false);

		$this->template
			->title($this->module_details['name'])
			->append_js('admin/filter.js')
			->set_partial('filters', 'admin/partials/debtors_filters')
			->set('pagination', $pagination)
			->set('sumtotal', $sumtotal)
			->set('products', $_products)
			->set('debtors', $debtors);

		$this->input->is_ajax_request()
			? $this->template->build('admin/tables/debtors')
			: $this->template->build('admin/debtors');

	}
	
	public function view($id = 0)
	{
		$id OR redirect('admin/invoice');
		
		$data = new stdClass();
		
		$data->invoice = $this->invoice_m->get($id);
		
		if($data->invoice->delete_status == 1) exit('Invoice Deleted');
		
		$supply_idz = json_decode($data->invoice->supply_idz, TRUE);
		
		$debt_idz = $data->invoice->debt_idz ? json_decode($data->invoice->debt_idz, TRUE) : array(0);
		
		//$data->debt_collected_idz = $data->invoice->cleared_debts ? json_decode($data->invoice->cleared_debts, TRUE) : array();
		
		$data->count_data = count($supply_idz);
		
		if($this->input->post())
		{
			$post_data = $this->input->post();
			
			if($post_data['btnAction'] == 'update')
			{
				role_or_die('invoice', 'approve_invoice');
				
				$update_data = array();
				foreach($supply_idz as $sid)
				{
					if(array_key_exists('paid_'.$sid, $post_data))
					{
						$update_data[] = array(
						'id' => $sid,
						'paid' => $post_data['paid_'.$sid]
						);
					}
				}
				//print_r($update_data);exit;
				
			$this->db->trans_start();
			
			$this->db->update_batch('default_supply', $update_data, 'id');
			
			$this->db->trans_complete();
			
			if($this->db->trans_status() === TRUE)
			{
				$this->session->set_flashdata('success', 'Invoice updated successfully');
			}
			else
			{
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Invoice update error, please try again.');
			}
				
			}
			elseif($post_data['btnAction'] == 'approve')
			{
				role_or_die('invoice', 'approve_invoice');
				
				//updates the supply table's paid column
				$update_data = array();
				foreach($supply_idz as $sid)
				{
					if(array_key_exists('paid_'.$sid, $post_data))
					{
						$update_data[] = array(
						'id' => $sid,
						'paid' => $post_data['paid_'.$sid]
						);
					}
				}
				
				//insert data for cashier's collections
				$collection_data = array();
				foreach($supply_idz as $cid)
				{
					if(!empty($post_data['paid_'.$cid]))
					{
						$collection_data[] = array(
							'cashier_id' => $this->current_user->id,
							'supply_id' => $cid,
							'c_type' => 'i',
							'amount' => $post_data['paid_'.$cid],
							'date_added' => date('Y-m-d H:i:s', time()),
							'date_added_x' => date('Y-m-d', time())
						);
					}
				}
				
				//insert debts that have been paid into cashiers collection also
				$cleared_debts = array();
				foreach($debt_idz as $did)
				{
					if(isset($post_data['pay_'.$did]))
					{
						$cleared_debts[] = $did;
						$collection_data[] = array(
							'cashier_id' => $this->current_user->id,
							'supply_id' => $did,
							'c_type' => 'd',
							'amount' => $post_data['debt_'.$did],
							'date_added' => date('Y-m-d H:i:s', time()),
							'date_added_x' => date('Y-m-d', time())
						);
					}
				}
				
		$this->db->trans_start();
		
		$insert_id = $this->db->insert_batch('default_collections', $collection_data);
		
		//incase the cashier 4got to update the invoice
		$this->db->update_batch('default_supply', $update_data, 'id');
		
		//lets update the invoice table now
		$this->invoice_m->update($id, array(
								'approved'=>'yes', 
								'approved_date'=>date('Y-m-d H:i:s', now()),
								'approved_by'=>$this->current_user->id,
								'cleared_debts'=> $cleared_debts ? json_encode($cleared_debts) : null
								));
				
					//clearing the selected debts
					if(!empty($cleared_debts))
					{
						$this->db->set('paid', 'o_total', FALSE);
						$this->db->where_in('id', $cleared_debts);
						$this->db->update('default_supply');
					}
					
					//setting supply data to remitted
					$this->db->where_in('id', $supply_idz);
					$this->db->update('default_supply', array('remitted_status' => 1));
					
					//register debts
					
					
			$this->db->trans_complete();
			
			if ($this->db->trans_status() === TRUE)
			{
				$this->session->set_flashdata('success', 'Invoice approved successfully');
			}
			else
			{
				$this->session->set_flashdata('error', 'Invoice approval error, call the admin for assistance.');
			}
			redirect(current_url());
		}
		}
		
		$data->invoice_data = $this->invoice_m->get_invoice_data($supply_idz);
		
		$data->invoice_total = $this->invoice_m->get_invoice_total($supply_idz);
		
		$data->debt_data = $this->invoice_m->get_invoice_data($debt_idz);
		
		$this->template
			->set_layout('modal', 'admin')
			->append_js('module::validate/dist/jquery.validate.min.js')
			->build('admin/invoice', $data);
	}
	
	public function printx($id = 0, $type = 'invoice')
	{
		role_or_die('invoice', 'print_invoice');
		
		$id OR redirect('admin/invoice/debtors');
		
		$data = new stdClass();
		
		$data->invoice = $this->invoice_m->get($id);
		
		$rinvoice_data = $this->invoice_m->get($id);
		
		$invoice_debt = $data->invoice->debt_total;
		
		$supply_idz = json_decode($data->invoice->supply_idz, TRUE);
		
		$data->invoice_data = $this->invoice_m->get_invoice_data($supply_idz);
		
		$data->invoice_total = $this->invoice_m->get_invoice_total($supply_idz);
		
		$debt_idz = $data->invoice->cleared_debts ? json_decode($data->invoice->cleared_debts, TRUE) : array(0);
		
		$o_debt_idz = $data->invoice->debt_idz ? json_decode($data->invoice->debt_idz, TRUE) : array(0);
		
		$not_paid_debt_idz = array_diff($o_debt_idz, $debt_idz);
		//dump($not_paid_debt_idz);
		$data->np_debt_data = !empty($not_paid_debt_idz) ? $this->invoice_m->get_invoice_data($not_paid_debt_idz) : array();
		
		$data->debt_data = $this->invoice_m->get_collected_debt_data($debt_idz);
		
		//$data->debt_data = array_merge($data->debt_data, $data->np_debt_data);
	
		$data->debt_total = $this->invoice_m->get_debt_collected_total($debt_idz);
		
		$this->template
			->set('invoice_debt', $invoice_debt)
			->set('rinvoice_data', $rinvoice_data)
			->set('debt_idz', $debt_idz);
		$type == 'invoice'
			? $this->template->set_layout('modal', 'admin')
			: $this->template->set_layout('plain', 'admin');
		$type == 'invoice' 
			? $this->template->build('admin/print_invoice', $data)
			: $this->template->build('admin/print_receipt', $data);
	}
	
	//Still Todo
	public function debt_print($id = 0)
	{
		role_or_die('invoice', 'collect_debt');
		
		$id OR redirect('admin/invoice/debtors');
		
		$this->load->model('supply/supply_m');
		
		$data = new stdClass();
		
		$data->supply = $this->supply_m->get($id);
		
		$data->agent = $this->agent_m->get_agent($data->supply->ag_id);
		
		$this->template
			->set_layout('plain', 'admin')
			->build('admin/debt_receipt', $data);
	}
	
	public function clear_debt($id = 0)
	{
		role_or_die('invoice', 'collect_debt');
		
		$ids = ($id) ? array($id) : $this->input->post('action_to');
		
		$this->load->model('supply/supply_m');
		
		$collection_data = array();
		
		foreach($ids as $d)
		{
		$data = $this->supply_m->get($d);
		
		$debt = $data->o_total - $data->paid;
		
		$collection_data[] = array(
							'cashier_id' => $this->current_user->id,
							'supply_id' => $d,
							'c_type' => 'd',
							'amount' => $debt,
							'date_added' => date('Y-m-d H:i:s', time()),
							'date_added_x' => date('Y-m-d', time())
						);
		}
		$this->db->trans_start();
		
		$this->db->insert_batch('default_collections', $collection_data);
		
		$this->db->set('paid', 'o_total', FALSE);
		$this->db->set('remitted_status', 1, FALSE);
		$this->db->where_in('id', $ids);
		$this->db->update('default_supply');
		
		$this->db->trans_complete();
		
		if ($this->db->trans_status() === TRUE)
		{
			$this->session->set_flashdata('success', 'Agent\'s debt cleared successfully');
		}
		else
		{
			$this->session->set_flashdata('error', 'Error occured, alert admin for assistance.');
		}
		
		redirect('admin/invoice/debtors');
		
		$this->template
			->set_layout('modal', 'admin')
			->build('admin/debt_receipt', $data);
	}
	
	
	public function print_debt_receipt($id = 0)
	{
		role_or_die('invoice', 'collect_debt');
		
		$ids = ($id) ? array($id) : $this->input->post('action_to');
		if(empty($ids)) redirect('admin/invoice/debtors');
		$this->load->model('supply/supply_m');
		
		$debts_data = array();
		$debts_ids = array();
		
		$data['debts'] = $this->supply_m->get_debts_data_print($ids);
		$data['totdebts'] = $this->supply_m->get_agent_debt_total($data['debts'][0]->ag_id);
		
		if(!empty($data['debts']))
		{
			foreach($data['debts'] as $debts)
			{
				$debts_data[] = $debts->agent_code;
				$debts_ids[] = $debts->id;
			}
		}
		
		$unique_agent = array_unique($debts_data);
		
		if(count($unique_agent) > 1)
		{
			$this->session->set_flashdata('error', 'Please choose same agents');
			redirect('admin/invoice/debtors');
		}
		
		$data['debt_total'] = $this->supply_m->get_agent_debt_total_print($ids);
		$data['outstanding'] = $data['totdebts'] - $data['debt_total'];
		$data['debts_ids'] = $debts_ids;
		
		$this->template
			->set_layout('modal', 'admin')
			->build('admin/print_debt_receipt', $data);
	}

	/**
	 * Delete invoice
	 *
	 * @param int $id The ID of the invoice post to delete
	 */
	public function delete($id = 0)
	{
		role_or_die('invoice', 'delete_invoice');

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
				if ($post = $this->invoice_m->get($id))
				{
					if ($this->invoice_m->update($id, array('delete_status'=>1, 'deleted_by'=>$this->current_user->id)))
					{
						// Wipe cache for this model, the content has changed
						$this->pyrocache->delete('invoice_m');
						$post_titles[] = $post->id;
						$deleted_ids[] = $id;
					}
				}
			}

			// Fire an event. We've deleted one or more invoice posts.
			Events::trigger('post_deleted', $deleted_ids);
		}

		// Some pages have been deleted
		if ( ! empty($post_titles))
		{
			// Only deleting one page
			if (count($post_titles) == 1)
			{
				$this->session->set_flashdata('success', 'Invoice deleted successfully');
			}
			// Deleting multiple pages
			else
			{
				$this->session->set_flashdata('success', 'Invoice deleted successfully');
			}
		}
		// For some reason, none of them were deleted
		else
		{
			$this->session->set_flashdata('notice', 'No invoice deleted');
		}

		redirect('admin/invoice');
	}
	
	
	/**
	 * Delete invoice
	 *
	 * @param int $id The ID of the invoice post to delete
	 */
	public function coll_delete($id = 0)
	{
		role_or_die('invoice', 'delete_coll');

		// Delete one
		$ids = ($id) ? array($id) : $this->input->post('action_to');
		
		$deleted_ids = array();
		
		// Go through the array of slugs to delete
		if ( ! empty($ids))
		{
			$this->load->model('collections_m');
			
			foreach ($ids as $id)
			{
				// Get the current page so we can grab the id too
				if ($post = $this->collections_m->get($id))
				{
					$this->db->set('paid', "paid - {$post->amount}", FALSE);
					//$this->db->set('remitted_status', 0, FALSE);
					$this->db->where('id', $post->supply_id);
					if($this->db->update('default_supply'))
					{
						$deleted_ids[] = $id;
						$this->collections_m->delete($id);
						// Wipe cache for this model, the content has changed
						$this->pyrocache->delete('collections_m');
					}
				}
			}
		}

		// Some pages have been deleted
		if ( ! empty($deleted_ids))
		{
			// Only deleting one page
			if (count($deleted_ids) == 1)
			{
				$this->session->set_flashdata('success', 'Collection deleted successfully');
			}
			// Deleting multiple pages
			else
			{
				$this->session->set_flashdata('success', 'Collection deleted successfully');
			}
		}
		// For some reason, none of them were deleted
		else
		{
			$this->session->set_flashdata('notice', 'No collection deleted');
		}

		redirect('admin/invoice/cashier');
	}
	
	/**
	 * Edit supply post
	 *
	 * @param int $id The ID of the supply post to edit
	 */
	public function coll_edit($id = 0)
	{
		role_or_die('invoice', 'edit_coll');
		
		$id or redirect('admin/invoice/cashier');
		
		$d = new stdClass();
		
		$this->load->model('collections_m');
		
		$post = $this->collections_m->get($id);
		
		$this->load->model('supply/supply_m');

		$supply = $this->supply_m->get($post->supply_id);
		
		$d->edition = $this->edition_m->get($supply->ed_id);
		
		$d->prod = $this->product_m->get($supply->prod_id);

		$d->agent = $this->agent_m->get($supply->ag_id);
		
		/** @var array The validation rules */
		$rules = array(
			array(
			'field' => 'amount',
			'label' => 'Amount',
			'rules' => 'trim|required|numeric'
		)
		);
		// Merge and set our validation rules
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run())
		{
			$data = array(
			'amount' => $this->input->post('amount'),
			);
			
			$supply_data = array(
			'paid' => $this->input->post('amount'),
			);
		
		$this->db->trans_start();
			
		$this->db->update('default_supply', $supply_data, array('id' => $post->supply_id));
		
		$this->db->update('default_collections', $data, array('id' => $post->id));
			
		$this->db->trans_complete();
			
		if($this->db->trans_status() === TRUE)
		{
			$this->session->set_flashdata('success', 'Collection updated successfully');
		}
		else
		{
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Collection update error, please try again.');
		}
			// Redirect back to the form or main page
			($this->input->post('btnAction') == 'save_exit') ? redirect('admin/invoice/cashier') : redirect('admin/invoice/coll_edit/'.$id);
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
			->title($this->module_details['name'], 'Editing Collection')
			->set_layout('modal', 'admin')
			->append_js('jquery/jquery.tagsinput.js')
			->append_js('module::invoice_form.js')
			->append_css('jquery/jquery.tagsinput.css')
			->append_js('module::validate/dist/jquery.validate.min.js')
			->set('post', $post)
			->set('supply', $supply)
			->build('admin/coll_edit', $d);
	}
}