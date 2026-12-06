<?php defined('BASEPATH') or exit('No direct script access allowed');
/**
 *
 * @author  PyroCMS Dev Team
 * @package PyroCMS\Core\Modules\report\Controllers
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
	 * - load the report and report_categories models
	 * - load the keywords and form validation libraries
	 * - set the hours, minutes and categories template variables.
	 */
	public function __construct()
	{
		parent::__construct();

		$this->load->model(array('report_m', 'agent/agent_m', 'product/product_m', 'product/edition_m','agent/agent_zones_m'));
		
		$this->lang->load(array('report'));

		$this->load->library(array('form_validation'));

		$_agents = array();
		if ($agents = $this->agent_m->get_agents())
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
			->append_css('module::report.css');
	}

	/**
	 * Show all created report posts
	 */
	public function index()
	{
		//set the base/default where clause
		$base_where = array();
		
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
		
		if ($this->input->post('edition') && !$this->input->post('editionx'))
		{
			$base_where['editions.edition_no'] = $this->input->post('edition');
		}
		
		if ($this->input->post('edition') && $this->input->post('editionx'))
		{
			$base_where['edition_no >='] = $this->input->post('edition');
			$base_where['edition_no <='] = $this->input->post('editionx');
		}
		
		if ($this->input->post('type'))
		{
			$base_where['type'] = $this->input->post('type');
		}
		
		if ($this->input->post('date'))
		{
			$base_where['date'] = $this->input->post('date');
		}
		
		if ($this->input->post('date_managed'))
		{
			$base_where['suppy_last_edit'] = $this->input->post('date_managed');
		}

		// Create pagination links
		$total_rows = $this->report_m->count_by($base_where);
		$pagination = create_pagination('admin/report/index', $total_rows);
		
		// Using this data, get the relevant results
		$report = $this->report_m
			->limit($pagination['limit'], $pagination['offset'])
			->get_many_by($base_where);
		
		$this->session->set_userdata('export_query', $this->db->last_query());
		
		$sumtotal = $this->report_m->get_total($base_where);
		//$debttotal = $this->debt->get_debts_total($base_where);

		//do we need to unset the layout because the request is ajax?
		$this->input->is_ajax_request() and $this->template->set_layout(false);

		$this->template
			->title($this->module_details['name'])
			->append_js('admin/filter.js')
			->set_partial('filters', 'admin/partials/filters')
			->set('pagination', $pagination)
			->set('report', $report)
			->set('sumtotal', $sumtotal);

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
		}
		$this->load->model('collections_m');
		
		//set the base/default where clause
		$base_where = array();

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
		$pagination = create_pagination('admin/report/cashier', $total_rows);
		
		// Using this data, get the relevant results
		$collections = $this->collections_m
			->limit($pagination['limit'], $pagination['offset'])
			->get_many_by($base_where);
		
		$this->session->set_userdata('export_query', $this->db->last_query());
		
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
		
		$this->load->model('supply_m');
		
		//set the base/default where clause
		$base_where = array('remitted_status'=>1);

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
		
		if ($this->input->post('volume'))
		{
			$base_where['vol_no'] = $this->input->post('volume');
		}
		

		// Create pagination links
		$total_rows = $this->supply_m->debtors_count_by($base_where);
		$pagination = create_pagination('admin/report/debtors', $total_rows);
		
		// Using this data, get the relevant results
		$debtors = $this->supply_m
			->limit($pagination['limit'], $pagination['offset'])
			->get_debts_data($base_where);
		$this->session->set_userdata('export_query', $this->db->last_query());	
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
	
	public function export($table = 'supply', $type = 'csv')
	{
		$this->load->helper('download');
		$this->load->library('format');

		$table_list = array('supply');

		if($this->session->userdata('export_query'))
		{
			$this->report_m->export($table, $type, $this->session->userdata('export_query'));
		}
		else
		{
			redirect('admin/report');
		}
	}
}