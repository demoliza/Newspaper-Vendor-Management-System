<?php defined('BASEPATH') or exit('No direct script access allowed');
/**
 *
 * @author  PyroCMS Dev Team
 * @package PyroCMS\Core\Modules\product\Controllers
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
	 * - load the product and product_categories models
	 * - load the keywords and form validation libraries
	 * - set the hours, minutes and categories template variables.
	 */
	public function __construct()
	{
		parent::__construct();

		$this->load->model(array('product_m'));
		$this->lang->load(array('product'));

		$this->load->library(array('form_validation'));

		// Date ranges for select boxes
		$this->template
			->append_css('module::product.css');
	}

	/**
	 * Show all created product posts
	 */
	public function index()
	{
		//set the base/default where clause
		$base_where = array('status' => 'all');

		if ($this->input->post('f_status'))
		{
			$base_where['status'] = $this->input->post('f_status');
		}

		if ($this->input->post('f_keywords'))
		{
			$base_where['keywords'] = $this->input->post('f_keywords');
		}

		// Create pagination links
		$total_rows = $this->product_m->count_by($base_where);
		$pagination = create_pagination('admin/product/index', $total_rows);

		// Using this data, get the relevant results
		$product = $this->product_m
			->limit($pagination['limit'], $pagination['offset'])
			->get_many_by($base_where);

		//do we need to unset the layout because the request is ajax?
		$this->input->is_ajax_request() and $this->template->set_layout(false);

		$this->template
			->title($this->module_details['name'])
			->append_js('admin/filter.js')
			->set_partial('filters', 'admin/partials/filters')
			->set('pagination', $pagination)
			->set('product', $product);

		$this->input->is_ajax_request()
			? $this->template->build('admin/tables/posts')
			: $this->template->build('admin/index');

	}

	/**
	 * Create new post
	 */
	public function create()
	{
		role_or_die('product', 'create_product');

		$post = new stdClass();
		// Get the product stream.
		$this->load->driver('Streams');
		$stream = $this->streams->streams->get_stream('product', 'products');
		$stream_fields = $this->streams_m->get_stream_fields($stream->id, $stream->stream_namespace);

		// Get the validation for our custom product fields.
		$product_validation = $this->streams->streams->validation_array($stream->stream_slug, $stream->stream_namespace, 'new');
		
		// Combine our validation rules.
		$rules = array_merge($this->validation_rules, $product_validation);

		// Set our validation rules
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run())
		{
			$created_on = now();
			// Insert a new product entry.
			// These are the values that we don't pass through streams processing.
			$extra = array(
				'created'		  => date('Y-m-d H:i:s', $created_on),
			);
			
			if ($id = $this->streams->entries->insert_entry($_POST, 'product', 'products', array('created'), $extra))
			{
				$this->pyrocache->delete_all('product_m');
				$this->session->set_flashdata('success', sprintf($this->lang->line('product:post_add_success'), $this->input->post('product_title')));

			}
			else
			{
				$this->session->set_flashdata('error', lang('product:post_add_error'));
			}

			// Redirect back to the form or main page
			($this->input->post('btnAction') == 'save_exit') ? redirect('admin/product') : redirect('admin/product/edit/'.$id);
		}
		else
		{
			// Go through all the known fields and get the post values
			$post = new stdClass;
			foreach ($this->validation_rules as $key => $field)
			{
				$post->$field['field'] = set_value($field['field']);
			}
		}

		// Set Values
		$values = $this->fields->set_values($stream_fields, null, 'new');

		// Run stream field events
		$this->fields->run_field_events($stream_fields, array(), $values);

		$this->template
			->title($this->module_details['name'], lang('product:create_title'))
			->append_metadata($this->load->view('fragments/wysiwyg', array(), true))
			->append_js('jquery/jquery.tagsinput.js')
			->append_js('module::product_form.js')
			->append_css('jquery/jquery.tagsinput.css')
			->set('stream_fields', $this->streams->fields->get_stream_fields($stream->stream_slug, $stream->stream_namespace, $values))
			->set('post', $post)
			->build('admin/form');
	}

	/**
	 * Edit product post
	 *
	 * @param int $id The ID of the product post to edit
	 */
	public function edit($id = 0)
	{
		role_or_die('product', 'edit_product');
		
		$id or redirect('admin/product');

		$post = $this->product_m->get($id);
		
		// They are trying to put this live
		if ($post->product_status != 'live' and $this->input->post('status') == 'live')
		{
			role_or_die('product', 'put_live');
		}
		
		// Load up streams
		$this->load->driver('Streams');
		$stream = $this->streams->streams->get_stream('product', 'products');
		$stream_fields = $this->streams_m->get_stream_fields($stream->id, $stream->stream_namespace);

		// Get the validation for our custom product fields.
		$product_validation = $this->streams->streams->validation_array($stream->stream_slug, $stream->stream_namespace, 'edit');

		// Merge and set our validation rules
		$this->form_validation->set_rules(array_merge($this->validation_rules, $product_validation));

		if ($this->form_validation->run())
		{
			if ($this->streams->entries->update_entry($id, $_POST, 'product', 'products', array('updated'), $extra = array()))
			{
				$this->session->set_flashdata(array('success' => sprintf(lang('product:edit_success'), $this->input->post('product_title'))));
			
				//echo "<script>setTimeout(parent.$.fn.colorbox.close, 300);</script>";
			}
			else
			{
				$this->session->set_flashdata('error', lang('product:edit_error'));
			}
			
			
			// Redirect back to the form or main page
			($this->input->post('btnAction') == 'save_exit') ? redirect('admin/product') : redirect('admin/product/edit/'.$id);
			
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
			->title($this->module_details['name'], sprintf(lang('product:edit_title'), $post->product_title))
			->append_metadata($this->load->view('fragments/wysiwyg', array(), true))
			->append_js('jquery/jquery.tagsinput.js')
			->append_js('module::product_form.js')
			->set('stream_fields', $this->streams->fields->get_stream_fields($stream->stream_slug, $stream->stream_namespace, $values, $post->id))
			->append_css('jquery/jquery.tagsinput.css')
			->set('post', $post)
			->build('admin/form');
	}

	
	public function editions($product_id = 0)
	{
		$product_id OR redirect('admin/product');
		
		$this->load->model('edition_m');
		
		$base_where = array('product_id'=>$product_id);
		
		// Create pagination links
		$total_rows = $this->edition_m->count_by($base_where);
		$pagination = create_pagination('admin/product/editions/'.$product_id, $total_rows, 25, 5);
		// Using this data, get the relevant results
		$editions = $this->edition_m
			->limit($pagination['limit'], $pagination['offset'])
			->order_by('vol_no', 'DESC')
			->order_by('edition_no', 'DESC')
			->get_many_by($base_where);
			
		$product = $this->product_m->get($product_id);
		
		$this->template
			->title($this->module_details['name'])
			->set_layout('modal', 'admin')
			->set('pagination', $pagination)
			->set('editions', $editions)
			->set('product', $product)
			->build('admin/editions');
	}
	/**
	 * Add product editions
	 *
	 * @param int $id The ID of the product post to preview
	 */
	public function add_edition($id = 0)
	{
		role_or_die('product', 'create_product');
		
		$id OR redirect('admin/product');
		
		$this->load->model('edition_m');
		
		/** @var array The validation rules */
		$rules = array(
			array(
			'field' => 'edition_no',
			'label' => 'Edition Number',
			'rules' => 'trim|required|numeric|callback__check_edition'
		),
		array(
			'field' => 'vol_no',
			'label' => 'Volume Number',
			'rules' => 'trim|required|numeric'
		),
		array(
			'field' => 'quantity',
			'label' => 'Quantity Supplied',
			'rules' => 'trim|numeric'
		));
		
		$product = $this->product_m->get($id);
		
		// Set our validation rules
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run())
		{
			$created_on = now();
			// Insert a new product entry.
			// These are the values that we don't pass through streams processing.
			$data = array(
				'product_id'		  => $id,
				'edition_no'		  => $this->input->post('edition_no'),
				'vol_no'		  	  => $this->input->post('vol_no'),
				'quantity'		  	  => $this->input->post('quantity') ? $this->input->post('quantity') : 0,
				'date_added'		  => date('Y-m-d H:i:s', $created_on),
			);
			
			if ($this->db->insert('default_editions', $data))
			{
				$insert_id =  $this->db->insert_id();
				
				$this->session->set_flashdata('success', 'Edition '.$this->input->post('edition_no').' added.');

			}
			else
			{
				$this->session->set_flashdata('error', 'Unable to add edition');
			}

			// Redirect back to the form or main page
			($this->input->post('btnAction') == 'save_exit') ? redirect('admin/product/editions/'.$id) : redirect('admin/product/edit_edition/'.$insert_id);
		}
		else
		{
			// Go through all the known fields and get the post values
			$edition = new stdClass;
			foreach ($rules as $key => $field)
			{
				$edition->$field['field'] = set_value($field['field']);
			}
		}
		$this->template
			->set_layout('modal', 'admin')
			->set('edition', $edition)
			->set('product', $product)
			->build('admin/add_edition');
	}
	
	
	/**
	 * Edit product editions
	 *
	 * @param int $id The ID of the product post to preview
	 */
	public function edit_edition($id = 0)
	{
		role_or_die('product', 'edit_product');
		
		$id OR redirect('admin/prodcuts');
		
		$this->load->model('edition_m');
		
		/** @var array The validation rules */
		$rules = array(
			array(
			'field' => 'edition_no',
			'label' => 'Edition Number',
			'rules' => 'trim|required|numeric|callback__check_edition['.$id.']'
		),
		array(
			'field' => 'vol_no',
			'label' => 'Volume Number',
			'rules' => 'trim|required|numeric'
		),
		array(
			'field' => 'quantity',
			'label' => 'Quantity Supplied',
			'rules' => 'trim|numeric'
		));
		
		$edition = $this->edition_m->get($id);
		
		$product = $this->product_m->get($edition->product_id);
		
		// Set our validation rules
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run())
		{
			$data = array(
				'edition_no' => $this->input->post('edition_no'),
				'vol_no'	 => $this->input->post('vol_no'),
				'quantity'	 => $this->input->post('quantity') ? $this->input->post('quantity') : 0
			);
			
			if ($update_id = $this->db->update('default_editions', $data, "id = $id"))
			{
				$this->session->set_flashdata('success', 'Edition '.$this->input->post('edition_no').' edited successfully');

			}
			else
			{
				$this->session->set_flashdata('error', 'Unable to edit edition');
			}

			// Redirect back to the form or main page
			($this->input->post('btnAction') == 'save_exit') ? redirect('admin/product/editions/'.$product->id) : redirect('admin/product/edit_edition/'.$update_id);
		}
		else
		{
			// Go through all the known fields and get the post values
			foreach ($rules as $key => $field)
			{
				$field['field'] = set_value($field['field']);
			}
		}
		$this->template
			->set_layout('modal', 'admin')
			->set('edition', $edition)
			->set('product', $product)
			->build('admin/add_edition');
	}

	/**
	 * Helper method to determine what to do with selected items from form post
	 */
	public function action()
	{
		switch ($this->input->post('btnAction'))
		{
			case 'publish':
				$this->publish();
				break;

			case 'delete':
				$this->delete();
				break;

			default:
				redirect('admin/product');
				break;
		}
	}


	/**
	 * Delete product post
	 *
	 * @param int $id The ID of the product post to delete
	 */
	public function delete($id = 0)
	{

		role_or_die('product', 'delete_product');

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
				if ($post = $this->product_m->get($id))
				{
					if ($this->product_m->delete($id))
					{
						// Wipe cache for this model, the content has changed
						$this->pyrocache->delete('product_m');
						$post_titles[] = $post->title;
						$deleted_ids[] = $id;
					}
				}
			}

			// Fire an event. We've deleted one or more product posts.
			Events::trigger('post_deleted', $deleted_ids);
		}

		// Some pages have been deleted
		if ( ! empty($post_titles))
		{
			// Only deleting one page
			if (count($post_titles) == 1)
			{
				$this->session->set_flashdata('success', sprintf($this->lang->line('product:delete_success'), $post_titles[0]));
			}
			// Deleting multiple pages
			else
			{
				$this->session->set_flashdata('success', sprintf($this->lang->line('product:mass_delete_success'), implode('", "', $post_titles)));
			}
		}
		// For some reason, none of them were deleted
		else
		{
			$this->session->set_flashdata('notice', lang('product:delete_error'));
		}

		redirect('admin/product');
	}

	
	
	public function _check_title($title, $id = null)
	{
		$this->form_validation->set_message('_check_title', sprintf(lang('product:already_exist_error'), lang('global:title')));

		return $this->product_m->check_exists('title', $title, $id);
	}

	
	public function _check_slug($code, $id = null)
	{
		$this->form_validation->set_message('_check_slug', 'Product code already exist');

		return $this->product_m->check_exists('product_code', $code, $id);
	}
	
	
	public function _check_edition($edition_no, $id = null)
	{
		//echo $edition_no.'---'.$id;exit;
		
		$vol_no = $this->input->post('vol_no');
		
		$product_id = $this->input->post('product_id');
		//echo $product_id; exit;
		$this->form_validation->set_message('_check_edition', 'Edition already exist');
		
		$check_data = array(
						'product_id'=>$product_id, 
						'vol_no'=>$vol_no, 
						'edition_no'=>$edition_no
						);
						
		return $this->edition_m->check_exists($check_data, $id);
	}
	
}
