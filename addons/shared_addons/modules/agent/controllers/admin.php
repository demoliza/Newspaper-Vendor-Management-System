<?php defined('BASEPATH') or exit('No direct script access allowed');
/**
 *
 * @author  PyroCMS Dev Team
 * @package PyroCMS\Core\Modules\agent\Controllers
 */
class Admin extends Admin_Controller
{
	/** @var string The current active section */
	protected $section = 'posts';

	/** @var array The validation rules */
	protected $validation_rules = array(
		'name' => array(
			'field' => 'name',
			'label' => 'Agent Name',
			'rules' => 'trim|htmlspecialchars|required|max_length[200]'
		),
		array(
			'field' => 'agent_code',
			'label' => 'Agent Code',
			'rules' => 'trim|required'
		),
		array(
			'field' => 'zone_id',
			'label' => 'Agent Zone',
			'rules' => 'trim|numeric'
		),
		array(
			'field' => 'status',
			'label' => 'Agent Status',
			'rules' => 'trim|required'
		),
		
	);

	/**
	 * Every time this controller controller is called should:
	 * - load the agent and agent_categories models
	 * - load the keywords and form validation libraries
	 * - set the hours, minutes and categories template variables.
	 */
	public function __construct()
	{
		parent::__construct();

		$this->load->model(array('agent_m', 'agent_zones_m'));
		$this->lang->load(array('agent', 'categories'));

		$this->load->library(array('form_validation'));

		$_zones = array();
		if ($zones = $this->agent_zones_m->order_by('zone')->get_all())
		{
			foreach ($zones as $zone)
			{
				$_zones[$zone->id] = $zone->zone;
			}
		}

		// Date ranges for select boxes
		$this->template
			->set('zones', $_zones)

			->append_css('module::agent.css');
	}

	/**
	 * Show all created agent posts
	 */
	public function index()
	{
		//set the base/default where clause
		$base_where = array('status' => 'all');

		//add post values to base_where if f_module is posted
		if ($this->input->post('f_category'))
		{
			$base_where['category'] = $this->input->post('f_category');
		}

		if ($this->input->post('f_status'))
		{
			$base_where['status'] = $this->input->post('f_status');
		}

		if ($this->input->post('f_keywords'))
		{
			$base_where['keywords'] = $this->input->post('f_keywords');
		}

		// Create pagination links
		$total_rows = $this->agent_m->count_by($base_where);
		$pagination = create_pagination('admin/agent/index', $total_rows);

		// Using this data, get the relevant results
		$agent = $this->agent_m
			->limit($pagination['limit'], $pagination['offset'])
			->get_many_by($base_where);

		//do we need to unset the layout because the request is ajax?
		$this->input->is_ajax_request() and $this->template->set_layout(false);

		$this->template
			->title($this->module_details['name'])
			->append_js('admin/filter.js')
			->set_partial('filters', 'admin/partials/filters')
			->set('pagination', $pagination)
			->set('agent', $agent);

		$this->input->is_ajax_request()
			? $this->template->build('admin/tables/posts')
			: $this->template->build('admin/index');

	}

	/**
	 * Create new post
	 */
	public function create()
	{
		role_or_die('agent', 'create_agent');
		
		$last_row = $this->agent_m->select('agent_code')->order_by('id', 'DESC')->limit(1)->get_all();
		
		$last_code =  (int)str_replace('EE', '', $last_row[0]->agent_code);
		
		$code = 'EE'.($last_code + 1);
		
		$post = new stdClass();
		// Get the agent stream.
		$this->load->driver('Streams');
		$stream = $this->streams->streams->get_stream('agent', 'agents');
		$stream_fields = $this->streams_m->get_stream_fields($stream->id, $stream->stream_namespace);

		// Get the validation for our custom agent fields.
		$agent_validation = $this->streams->streams->validation_array($stream->stream_slug, $stream->stream_namespace, 'new');
		
		// Combine our validation rules.
		$rules = array_merge($this->validation_rules, $agent_validation);

		// Set our validation rules
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run())
		{
			$created_on = now();
			// Insert a new agent entry.
			// These are the values that we don't pass through streams processing.
			$extra = array(
				'name'            => $this->input->post('name'),
				'agent_code'      => $code,
				'zone_id'      	  => $this->input->post('zone_id'),
				'status'          => $this->input->post('status'),
				'created_on'      => $created_on,
				'created'		  => date('Y-m-d H:i:s', $created_on),
				'added_by'        => $this->current_user->id
			);

			if ($id = $this->streams->entries->insert_entry($_POST, 'agent', 'agents', array('created'), $extra))
			{
				$this->pyrocache->delete_all('agent_m');
				$this->session->set_flashdata('success', sprintf($this->lang->line('agent:post_add_success'), $this->input->post('title')));

				// agent article has been updated, may not be anything to do with publishing though
				Events::trigger('post_created', $id);

				// They are trying to put this live
				if ($this->input->post('status') == 'live')
				{
					// Fire an event, we're posting a new agent!
					Events::trigger('post_published', $id);
				}
			}
			else
			{
				$this->session->set_flashdata('error', lang('agent:post_add_error'));
			}

			// Redirect back to the form or main page
			($this->input->post('btnAction') == 'save_exit') ? redirect('admin/agent') : redirect('admin/agent/edit/'.$id);
		}
		else
		{
			// Go through all the known fields and get the post values
			$post = new stdClass;
			foreach ($this->validation_rules as $key => $field)
			{
				$post->$field['field'] = set_value($field['field']);
			}
			$post->agent_code = $code;
		}

		// Set Values
		$values = $this->fields->set_values($stream_fields, null, 'new');

		// Run stream field events
		$this->fields->run_field_events($stream_fields, array(), $values);

		$this->template
			->title($this->module_details['name'], lang('agent:create_title'))
			->append_metadata($this->load->view('fragments/wysiwyg', array(), true))
			->append_js('jquery/jquery.tagsinput.js')
			->append_js('module::agent_form.js')
			->append_js('module::agent_category_form.js')
			->append_css('jquery/jquery.tagsinput.css')
			->set('stream_fields', $this->streams->fields->get_stream_fields($stream->stream_slug, $stream->stream_namespace, $values))
			->set('post', $post)
			->set('code', $code)
			->build('admin/form');
	}

	/**
	 * Edit agent post
	 *
	 * @param int $id The ID of the agent post to edit
	 */
	public function edit($id = 0)
	{
		role_or_die('agent', 'edit_agent');
		
		$id or redirect('admin/agent');

		$post = $this->agent_m->get($id);
		
		// They are trying to put this live
		if ($post->status != 'live' and $this->input->post('status') == 'live')
		{
			role_or_die('agent', 'put_live');
		}
		
		// Load up streams
		$this->load->driver('Streams');
		$stream = $this->streams->streams->get_stream('agent', 'agents');
		$stream_fields = $this->streams_m->get_stream_fields($stream->id, $stream->stream_namespace);

		// Get the validation for our custom agent fields.
		$agent_validation = $this->streams->streams->validation_array($stream->stream_slug, $stream->stream_namespace, 'new');

		// Merge and set our validation rules
		$this->form_validation->set_rules(array_merge($this->validation_rules, $agent_validation));

		if ($this->form_validation->run())
		{
			$extra = array(
				'name'            => $this->input->post('name'),
				'zone_id'      	  => $this->input->post('zone_id'),
				'status'           => $this->input->post('status'),
				'added_by'        => $this->current_user->id
			);

			if ($this->streams->entries->update_entry($id, $_POST, 'agent', 'agents', array('updated'), $extra))
			{
				$this->session->set_flashdata(array('success' => sprintf(lang('agent:edit_success'), $this->input->post('name'))));

			}
			else
			{
				$this->session->set_flashdata('error', lang('agent:edit_error'));
			}

			// Redirect back to the form or main page
			($this->input->post('btnAction') == 'save_exit') ? redirect('admin/agent') : redirect('admin/agent/edit/'.$id);
		}

		// Go through all the known fields and get the post values
		foreach ($this->validation_rules as $key => $field)
		{
			if (isset($_POST[$field['field']]))
			{
				$post->$field['field'] = set_value($field['field']);
			}
		}

		// Set Values
		$values = $this->fields->set_values($stream_fields, $post, 'edit');

		// Run stream field events
		$this->fields->run_field_events($stream_fields, array(), $values);

		$this->template
			->title($this->module_details['name'], sprintf(lang('agent:edit_title'), $post->name))
			->append_metadata($this->load->view('fragments/wysiwyg', array(), true))
			->append_js('jquery/jquery.tagsinput.js')
			->append_js('module::agent_form.js')
			->set('stream_fields', $this->streams->fields->get_stream_fields($stream->stream_slug, $stream->stream_namespace, $values, $post->id))
			->append_css('jquery/jquery.tagsinput.css')
			->set('post', $post)
			->build('admin/form');
	}

	/**
	 * Generate agent invoice
	 *
	 * @param int $id The ID of the agent
	 */
	public function invoice($id = 0)
	{
		role_or_die('agent', 'create_invoice');
		
		$this->load->model('supply/supply_m');
		$this->load->model('invoice/invoice_m');
		
		if($this->invoice_m->get_by(array('agent_id' => $id, 'approved'=>'no', 'delete_status'=>0)))
		{
			$this->session->set_flashdata('error', 'An invoice for this agent is pending please attend to it first.');
	
			redirect('admin/agent');
		
		}
		
		if($this->input->post('action_to'))
		{
			$idz = $this->input->post('action_to');
			
			$debt_idz = array();
			
			$debt = $this->supply_m->get_agent_debt_data($id);
			
			$debt_total = $this->supply_m->get_agent_debt_total($id);
			//echo $debt_total;exit;
			if(!empty($debt))
			{
				foreach($debt as $d) {
				
					$debt_idz[] = $d->id;
				}
			}
			
			$invoice_data = array(
				'agent_id' => $id,
				'supply_idz' => json_encode($idz),
				'debt_idz' => !empty($debt_idz) ? json_encode($debt_idz) : NULL,
				'invoice_total' => $this->supply_m->get_agent_invoice_total($idz),
				'debt_total' => $debt_total ? $debt_total : 0,
				'created' => date('Y-m-d H:i:s', now()),
				'date_created' => date('Y-m-d', now()),
				'created_by' => $this->current_user->id
			);
			
			if($insert_id = $this->invoice_m->insert($invoice_data))
			{
				$this->session->set_flashdata('success', 'Invoice successfully generated.');
				redirect('admin/agent');
			}
		}
		
		$data = new stdClass();
		
		$data->agent = $this->agent_m->get($id);
		
		$data->invoice = $this->supply_m->get_agent_invoice($id);
		
		$this->template
			->set_layout('modal', 'admin')
			->build('admin/generate_invoice', $data);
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
				redirect('admin/agent');
				break;
		}
	}


	/**
	 * Delete agent post
	 *
	 * @param int $id The ID of the agent post to delete
	 */
	public function delete($id = 0)
	{
		EXIT;
		role_or_die('agent', 'delete_agent');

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
				if ($post = $this->agent_m->get($id))
				{
					if ($this->agent_m->delete($id))
					{
						// Wipe cache for this model, the content has changed
						$this->pyrocache->delete('agent_m');
						$post_titles[] = $post->id;
						$deleted_ids[] = $id;
					}
				}
			}

			// Fire an event. We've deleted one or more agent posts.
			Events::trigger('post_deleted', $deleted_ids);
		}

		// Some pages have been deleted
		if ( ! empty($post_titles))
		{
			// Only deleting one page
			if (count($post_titles) == 1)
			{
				$this->session->set_flashdata('success', sprintf($this->lang->line('agent:delete_success'), $post_titles[0]));
			}
			// Deleting multiple pages
			else
			{
				$this->session->set_flashdata('success', sprintf($this->lang->line('agent:mass_delete_success'), implode('", "', $post_titles)));
			}
		}
		// For some reason, none of them were deleted
		else
		{
			$this->session->set_flashdata('notice', lang('agent:delete_error'));
		}

		redirect('admin/agent');
	}

	/**
	 * Callback method that checks the title of an post
	 *
	 * @param string $title The Title to check
	 * @param string $id
	 *
	 * @return bool
	 */
	public function _check_title($title, $id = null)
	{
		$this->form_validation->set_message('_check_title', sprintf(lang('agent:already_exist_error'), lang('global:title')));

		return $this->agent_m->check_exists('title', $title, $id);
	}

	/**
	 * Callback method that checks the slug of an post
	 *
	 * @param string $slug The Slug to check
	 * @param null   $id
	 *
	 * @return bool
	 */
	public function _check_slug($code, $id = null)
	{
		$this->form_validation->set_message('_check_slug', 'Agent code already exist');

		return $this->agent_m->check_exists('agent_code', $code, $id);
	}
}
