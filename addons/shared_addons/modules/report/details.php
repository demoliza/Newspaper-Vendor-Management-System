<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * report module
 *
 * @author  Ademola
 * @package PyroCMS\Core\Modules\report
 */
class Module_report extends Module
{
	public $version = '1.0.0';

	public function info()
	{
		$info = array(
			'name' => array(
				'en' => 'Reports'
			),
			'description' => array(
				'en' => 'Reports.',
			),
			'frontend' => false,
			'backend' => true,
			'skip_xss' => true,
			'menu' => 'content',

			'roles' => array(
				'view_report', 'generate_report'
			),

			'sections' => array(
				'posts' => array(
					'name' => 'report:posts_title',
					'uri' => 'admin/report',
					'shortcuts' => array(
						array(
							'name' => 'report:create_title',
							'uri' => 'admin/report/export',
							'class' => 'add',
						),
						array(
							'name' => 'report:list_title',
							'uri' => 'admin/report',
						),
						array(
							'name' => 'report:list_cashier',
							'uri' => 'admin/report/cashier',
						),
						array(
							'name' => 'report:list_debtors',
							'uri' => 'admin/report/debtors',
						),
					),
				),
				
			),
		);

		if (function_exists('group_has_role'))
		{
			if(group_has_role('report', 'admin_report_fields'))
			{
				$info['sections']['fields'] = array(
							'name' 	=> 'global:custom_fields',
							'uri' 	=> 'admin/report/fields',
								'shortcuts' => array(
									'create' => array(
										'name' 	=> 'streams:add_field',
										'uri' 	=> 'admin/report/fields/create',
										'class' => 'add'
										)
									)
							);
			}
		}

		return $info;
	}
	
	/*public function admin_menu(&$menu)
	{
		unset($menu['lang:cp:nav_report']);
		
		$menu['lang:cp:nav_report']['lang:cp:nav_report'] = 'admin/report';
		
		add_admin_menu_place('lang:cp:nav_report', 4);
	}*/

	public function install()
	{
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
