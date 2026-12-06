<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * The basic Ajax controller class.
 * 
 * @author      PyroCMS Dev Team
 * @copyright   Copyright (c) 2012, PyroCMS LLC
 * @package     PyroCMS\Core\Controllers
 */
class Ajax extends MY_Controller
{
	/**
	 * Used in a javascript callback url.
	 * 
	 * Basically this is just an interface to url_title() defined 
	 * in /system/cms/helpers/MY_url_helper.php.
	 * 
	 * @see /system/cms/modules/files/js/functions.js, url_title()
	 */
    public function url_title()
    {
        $this->load->helper('text');

        $slug = trim(url_title($this->input->post('title'), 'dash', true), '-');

        $this->output->set_output($slug);
    }
	
	public function valid_edition()
    {
        $this->load->model('product/edition_m');
		
		$product_id = (int)$this->input->post('product_id');
		$vol_no = (int)$this->input->post('volume');
		$edition_no = (int)$this->input->post('edition_no');
		
		$data = array(
		'product_id'=>$product_id, 
		'vol_no'=>$vol_no, 
		'edition_no'=>$edition_no
		);
		
        $valid = ($this->edition_m->get_by($data)) ? 'true' : 'false';
		//echo $valid; exit;
        $this->output
		->set_header("Cache-Control: no-store, no-cache, must-revalidate")
		->set_header("Cache-Control: post-check=0, pre-check=0")
		->set_header("Pragma: no-cache")
		->set_output($valid);
    }
	
	public function check_supply()
    {
        $this->load->model('supply/supply_m');
		
		$product_id = (int)$this->input->post('product_id');
		$vol_no = (int)$this->input->post('volume');
		$edition_no = (int)$this->input->post('edition_no');
		$agent_id = (int)$this->input->post('agent_id');
		
		$data = array(
			'prod_id'=>$product_id, 
			'volume'=>$vol_no, 
			'edition'=>$edition_no,
			'ag_id'=>$agent_id,
			'deleted_status'=>0
		);
		
        $valid = ($this->supply_m->get_by($data)) ? "false" : "true";
	
        $this->output
		//->set_header("Cache-Control: no-store, no-cache, must-revalidate")
		//->set_header("Cache-Control: post-check=0, pre-check=0")
		//->set_header("Pragma: no-cache")
		->set_output($valid);
    }

}
