<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Agent module
 *
 * @author  Ademola
 * @package PyroCMS\Core\Modules\agent
 */
class Module_agent extends Module
{
	public $version = '1.0.0';

	public function info()
	{
		$info = array(
			'name' => array(
				'en' => 'Agents'
			),
			'description' => array(
				'en' => 'Manage Agents.',
			),
			'frontend' => false,
			'backend' => true,
			'skip_xss' => true,
			'menu' => 'agent',

			'roles' => array(
				'create_agent', 'edit_agent', 'delete_agent', 'create_invoice'
			),

			'sections' => array(
				'posts' => array(
					'name' => 'agent:posts_title',
					'uri' => 'admin/agent',
					'shortcuts' => array(
						array(
							'name' => 'agent:create_title',
							'uri' => 'admin/agent/create',
							'class' => 'add',
						),
						array(
							'name' => 'agent:list_title',
							'uri' => 'admin/agent',
							'class' => '',
						),
						array(
							'name' => 'agent:list_invoice',
							'uri' => 'admin/invoice',
							'class' => '',
						),
					),
				),
				'categories' => array(
					'name' => 'cat:list_title',
					'uri' => 'admin/agent/categories',
					'shortcuts' => array(
						array(
							'name' => 'cat:create_title',
							'uri' => 'admin/agent/categories/create',
							'class' => 'add',
						),
					),
				),
			),
		);

		if (function_exists('group_has_role'))
		{
			if(group_has_role('agent', 'admin_agent_fields'))
			{
				$info['sections']['fields'] = array(
							'name' 	=> 'global:custom_fields',
							'uri' 	=> 'admin/agent/fields',
								'shortcuts' => array(
									'create' => array(
										'name' 	=> 'streams:add_field',
										'uri' 	=> 'admin/agent/fields/create',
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
		unset($menu['lang:cp:nav_agent']);
		
		$menu['lang:cp:nav_agent']['lang:cp:nav_agent'] = 'admin/agent';
		
		add_admin_menu_place('lang:cp:nav_agent', 1);
	}

	public function install()
	{
		$this->dbforge->drop_table('agent_categories');

		$this->load->driver('Streams');
		$this->streams->utilities->remove_namespace('agents');

		// Just in case.
		$this->dbforge->drop_table('agent');

		if ($this->db->table_exists('data_streams'))
		{
			$this->db->where('stream_namespace', 'agents')->delete('data_streams');
		}

		// Create the agent categories table.
		$this->install_tables(array(
			'agent_zones' => array(
				'id' => array('type' => 'INT', 'constraint' => 11, 'auto_increment' => true, 'primary' => true),
				'title' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => false, 'unique' => true),
			),
		));

		$this->streams->streams->add_stream(
			'lang:agent:agent_title',
			'agent',
			'agents',
			null,
			null
		);

		// Add the intro field.
		// This can be later removed by an admin.
		$intro_field = array(
			'name'		=> 'lang:agent:intro_label',
			'slug'		=> 'intro',
			'namespace' => 'agents',
			'type'		=> 'wysiwyg',
			'assign'	=> 'agent',
			'extra'		=> array('editor_type' => 'simple', 'allow_tags' => 'y'),
			'required'	=> true
		);
		$this->streams->fields->add_field($intro_field);

		// Ad the rest of the agent fields the normal way.
		$agent_fields = array(
				'name' => array('type' => 'VARCHAR', 'constraint' => 200, 'null' => false, 'unique' => true),
				'zone_id' => array('type' => 'INT', 'constraint' => 11, 'key' => true),
				'parsed' => array('type' => 'TEXT'),
				'created_on' => array('type' => 'INT', 'constraint' => 11),
				'updated_on' => array('type' => 'INT', 'constraint' => 11, 'default' => 0),
				'status' => array('type' => 'ENUM', 'constraint' => array('draft', 'live'), 'default' => 'draft'),
				'type' => array('type' => 'SET', 'constraint' => array('credit', 'booking')),
		);
		return $this->dbforge->add_column('agent', $agent_fields);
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
