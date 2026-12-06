<?php
class Backup extends Public_Controller  
{
	
	function __construct()
	{
		parent::__construct();
		
		ignore_user_abort(TRUE);
		ini_set("memory_limit","1000M");
	}
	
	function index()
	{
		$bkup_folder = 'data_backup';
		$backup_path = './' . $bkup_folder;
		
		
		if ( ! is_writable($backup_path))
		{
			if ( ! mkdir($backup_path, '0766')) die('Failed to create backup folder');			
			
			//else echo 'Backup folder was successfully created<br><br>';
			chmod($backup_path, 0777);
		}
		
		
		// need to do text here to make some fixes
		$db_back_prefs = array(
			'add_drop'    => TRUE,
			'add_insert'  => TRUE,
			'format'      => 'txt',
		);
		
		$this->load->dbutil();
		$backup = $this->dbutil->backup($db_back_prefs); 

		//fixes to work with PHPMYAdmin
		$backup = str_replace('\\\t', "\t",$backup);
		$backup = str_replace('\\\n', '\n', $backup);
		$backup = str_replace("\\'", "''", $backup);
		$backup = str_replace('\\\\', '', $backup);

		$this->load->helper('file');
		$this->load->library('zip');

		$backup_date = date('Y-m-d');
		$filename = 'bk_' . $backup_date . '.sql';
		$this->zip->add_data($filename, $backup);
		
		$zip_file = $backup_path . '/' .$filename.'.zip';
		
		if ($this->zip->archive($zip_file))
		{
			echo 'Database was successfully backed-up on ' . date('jS F, Y') . '<br><br>';
			
			//Delete old backup
			$old_date = date('Y-m-d', strtotime( '-1 days' ));
			$old_file_path = $backup_path . '/' . 'bk_' . $old_date . '.sql' . '.zip';
			if(file_exists($old_file_path))
			{
				//unlink($old_file_path);
				echo 'Old Backup for ' . date('jS F, Y', $old_date) . ' was successfully deleted<br><br>';
			}
		}
		else echo 'An internal error occurred<br><br>';
	}
	
}