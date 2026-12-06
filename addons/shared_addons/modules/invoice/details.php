<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * invoice module
 *
 * @author  Ademola
 * @package PyroCMS\Core\Modules\invoice
 */
class Module_invoice extends Module
{
	public $version = '1.0.0';

	public function info()
	{
		$info = array(
			'name' => array(
				'en' => 'Invoice'
			),
			'description' => array(
				'en' => 'Manage Invoices.',
			),
			'frontend' => false,
			'backend' => true,
			'skip_xss' => true,
			'menu' => 'invoice',

			'roles' => array(
				'collect_debt', 'approve_invoice','print_invoice','delete_invoice'
			),

			'sections' => array(
				'posts' => array(
					'name' => 'invoice:posts_title',
					'uri' => 'admin/invoice',
					'shortcuts' => array(
						array(
							'name' => 'invoice:create_title',
							'uri' => 'admin/agent',
							'class' => 'add',
						),
						array(
							'name' => 'invoice:list_title',
							'uri' => 'admin/invoice',
						),
						array(
							'name' => 'invoice:list_cashier',
							'uri' => 'admin/invoice/cashier',
						),
						array(
							'name' => 'invoice:list_debtors',
							'uri' => 'admin/invoice/debtors',
						),
					),
				),
				
			),
		);

		if (function_exists('group_has_role'))
		{
			if(group_has_role('invoice', 'admin_invoice_fields'))
			{
				$info['sections']['fields'] = array(
							'name' 	=> 'global:custom_fields',
							'uri' 	=> 'admin/invoice/fields',
								'shortcuts' => array(
									'create' => array(
										'name' 	=> 'streams:add_field',
										'uri' 	=> 'admin/invoice/fields/create',
										'class' => 'add'
										)
									)
							);
			}
		}

		return $info;
	}
	
	public function admin_menu(&$menu)
	{
		unset($menu['lang:cp:nav_invoice']);
		
		$menu['lang:cp:nav_invoice']['lang:cp:nav_invoice'] = 'admin/invoice';
		
		add_admin_menu_place('lang:cp:nav_invoice', 4);
	}

	public function install()
	{
		/*$this->load->driver('Streams');
		$this->streams->utilities->remove_namespace('invoices');

		// Just in case.
		$this->dbforge->drop_table('invoice');

		if ($this->db->table_exists('data_streams'))
		{
			$this->db->where('stream_namespace', 'invoices')->delete('data_streams');
		}

		$this->streams->streams->add_stream(
			'lang:invoice:invoice_title',
			'invoice',
			'invoices',
			null,
			null
		);*/
			return true;
	}

	public function uninstall()
	{
		// This is a core module, lets keep it around.
		return false;
	}

	public function upgrade($old_version)
	{
		return true;
	}
}
