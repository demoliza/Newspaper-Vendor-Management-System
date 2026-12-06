<fieldset id="filters">
	<legend><?php echo lang('global:filters') ?></legend>

	<?php echo form_open('', '', array('f_module' => $module_details['slug'])) ?>
		<ul>
			<li class="">
        		<span style="margin:0 30px 0 30px;">
<?php echo form_dropdown('agent', array(''=>'- Agent -') + $agents, '', 'id="agent"') ?>				</span>
				
				<span style="margin-right:20px;">
<?php echo form_dropdown('approval', array(''=>'- Status -', 'no'=>'Not Approved', 'yes'=>'Approved'), '', 'id="approval"') ?>
				</span>
				
				<?php
				if($this->current_user->group == 'admin'):
				?>
					<span style="margin-right:20px;">
					<?php echo form_dropdown('deleted', array(''=>'- Deleted Status-', 0=>'All', 1=>'Deleted'), '', 'id="deleted"') ?>
					</span>
				<?php endif;
				?>
    		</li>
			
			<li>
				<span>
				<?php echo form_input('date', '', 'placeholder="Select Date" id="datepicker" style="width: 150px;" class="date"') ?>
				</span>
			</li>
			
			<li class="">
				<?php echo anchor(current_url() . '#', 'Reset', 'class="button cancel"') ?>
			</li>
		</ul>
	<?php echo form_close() ?>
</fieldset>
<style>
#volume_chzn{
width:102px!important;
}
</style>