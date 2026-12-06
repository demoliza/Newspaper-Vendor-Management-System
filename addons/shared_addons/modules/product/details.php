<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Product module
 *
 * @author  Ademola
 * @package PyroCMS\Core\Modules\product
 */
class Module_product extends Module
{
	public $version = '1.0.0';

	public function info()
	{
		$info = array(
			'name' => array(
				'en' => 'Products'
			),
			'description' => array(
				'en' => 'Manage products.',
			),
			'frontend' => false,
			'backend' => true,
			'skip_xss' => true,
			'menu' => 'product',

			'roles' => array(
				'create_product', 'edit_product', 'delete_product'
			),

			'sections' => array(
				'posts' => array(
					'name' => 'product:posts_title',
					'uri' => 'admin/product',
					'shortcuts' => array(
						array(
							'name' => 'product:create_title',
							'uri' => 'admin/product/create',
							'class' => 'add',
						),
					),
				),
				
			),
		);

		if (function_exists('group_has_role'))
		{
			if(group_has_role('product', 'admin_product_fields'))
			{
				$info['sections']['fields'] = array(
							'name' 	=> 'global:custom_fields',
							'uri' 	=> 'admin/product/fields',
								'shortcuts' => array(
									'create' => array(
										'name' 	=> 'streams:add_field',
										'uri' 	=> 'admin/product/fields/create',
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
		unset($menu['lang:cp:nav_product']);
		
		$menu['lang:cp:nav_product']['lang:cp:nav_product'] = 'admin/product';
		
		add_admin_menu_place('lang:cp:nav_product', 3);
	}

	public function install()
	{
		$this->load->driver('Streams');
		$this->streams->utilities->remove_namespace('products');

		// Just in case.
		$this->dbforge->drop_table('product');

		if ($this->db->table_exists('data_streams'))
		{
			$this->db->where('stream_namespace', 'products')->delete('data_streams');
		}

		$this->streams->streams->add_stream(
			'lang:product:product_title',
			'product',
			'products',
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
