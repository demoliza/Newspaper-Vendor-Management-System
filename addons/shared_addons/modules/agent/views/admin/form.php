<section class="title">
<?php if ($this->method == 'create'): ?>
	<h4><?php echo lang('agent:create_title') ?></h4>
<?php else: ?>
	<h4><?php echo sprintf(lang('agent:edit_title'), $post->name) ?></h4>
<?php endif ?>
</section>

<section class="item">
<div class="content">

<?php echo form_open_multipart() ?>

<div class="tabs">

	<ul class="tab-menu">
		<li><a href="#agent-content-tab"><span><?php echo lang('agent:content_label') ?></span></a></li>
		<?php if ($stream_fields): ?><li><a href="#agent-custom-fields"><span><?php echo lang('global:custom_fields') ?></span></a></li><?php endif; ?>
	</ul>

	<!-- Content tab -->
	<div class="form_inputs" id="agent-content-tab">
		<fieldset>
			<ul>
				<li>
					<label for="title">Agent Name<span>*</span></label>
					<div class="input"><?php echo form_input('name', htmlspecialchars_decode($post->name), 'maxlength="100"') ?></div>
				</li>
				
				<li>
					<label for="title">Agent Code<span>*</span></label>
		<div class="input"><?php echo form_input('agent_code', $post->agent_code, 'readonly="readonly"') ?></div>
				</li>
	
				<li>
					<label for="status">Zone</label>
					<div class="input"><?php echo form_dropdown('zone_id', $zones, $post->zone_id) ?></div>
				</li>
				
				<li>
					<label for="status">Status</label>
					<div class="input"><?php echo form_dropdown('status', array('live'=>'Active', 'draft'=>'Inactive'), $post->status) ?></div>
				</li>
			</ul>
		</fieldset>
	</div>

	<?php if ($stream_fields): ?>

	<div class="form_inputs" id="agent-custom-fields">
		<fieldset>
			<ul>

				<?php foreach ($stream_fields as $field) echo $this->load->view('admin/partials/streams/form_single_display', array('field' => $field), true) ?>

			</ul>
		</fieldset>
	</div>

	<?php endif; ?>

</div>

<input type="hidden" name="row_edit_id" value="<?php if ($this->method != 'create'): echo $post->id; endif; ?>" />

<div class="buttons">
	<?php $this->load->view('admin/partials/buttons', array('buttons' => array('save', 'save_exit', 'cancel'))) ?>
</div>

<?php echo form_close() ?>

</div>
</section>