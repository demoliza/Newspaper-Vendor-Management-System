<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * supply module
 *
 * @author  Ademola
 * @package PyroCMS\Core\Modules\supply
 */
class Module_supply extends Module
{
	public $version = '1.0.0';

	public function info()
	{
		$info = array(
			'name' => array(
				'en' => 'Supplies'
			),
			'description' => array(
				'en' => 'Manage Supplies.',
			),
			'frontend' => false,
			'backend' => true,
			'skip_xss' => true,
			'menu' => 'supply',

			'roles' => array(
				'add_supply', 'edit_supply', 'delete_supply'
			),

			'sections' => array(
				'posts' => array(
					'name' => 'supply:posts_title',
					'uri' => 'admin/supply',
					'shortcuts' => array(
						array(
							'name' => 'supply:create_booking',
							'uri' => 'admin/supply/create_booking',
							'class' => 'add',
						),
						array(
							'name' => 'supply:create_credit',
							'uri' => 'admin/supply/create_credit',
							'class' => 'add',
						),
						array(
							'name' => 'supply:list_title',
							'uri' => 'admin/supply',
						),
					),
				),
				
			),
		);

		if (function_exists('group_has_role'))
		{
			if(group_has_role('supply', 'admin_supply_fields'))
			{
				$info['sections']['fields'] = array(
							'name' 	=> 'global:custom_fields',
							'uri' 	=> 'admin/supply/fields',
								'shortcuts' => array(
									'create' => array(
										'name' 	=> 'streams:add_field',
										'uri' 	=> 'admin/supply/fields/create',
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
		unset($menu['lang:cp:nav_supply']);
		
		$menu['lang:cp:nav_supply']['lang:cp:nav_supply'] = 'admin/supply';
		
		add_admin_menu_place('lang:cp:nav_supply', 2);
	}

	public function install()
	{
		$this->load->driver('Streams');
		$this->streams->utilities->remove_namespace('supplys');

		// Just in case.
		$this->dbforge->drop_table('supply');

		if ($this->db->table_exists('data_streams'))
		{
			$this->db->where('stream_namespace', 'supplys')->delete('data_streams');
		}

		$this->streams->streams->add_stream(
			'lang:supply:supply_title',
			'supply',
			'supplys',
			null,
			null
		);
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
