<fieldset id="filters">
	<legend><?php echo lang('global:filters') ?></legend>

	<?php echo form_open('', '', array('f_module' => $module_details['slug'])) ?>
		<ul>
			<li class="">
        		<label for="f_status"><?php echo lang('agent:status_label') ?></label>
        		<?php echo form_dropdown('f_status', array(0 => lang('global:select-all'), 'draft'=>lang('agent:draft_label'), 'live'=>lang('agent:live_label'))) ?>
    		</li>

			<li class="">
        		<label for="f_category"><?php echo lang('agent:category_label') ?></label>
       			<?php echo form_dropdown('f_category', array(0 => lang('global:select-all')) + $zones) ?>
    		</li>

			<li class="">
				<label for="f_category">Search by Agent Name or Agent Code</label>
				<?php echo form_input('f_keywords', '', 'style="width: 55%;"') ?>
			</li>

			<li class="">
				<?php echo anchor(current_url() . '#', lang('buttons:cancel'), 'class="cancel button red"') ?>
			</li>
		</ul>
	<?php echo form_close() ?>
</fieldset>
