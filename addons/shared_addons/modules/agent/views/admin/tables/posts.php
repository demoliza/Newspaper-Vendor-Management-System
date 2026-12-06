	<table cellspacing="0">
		<thead>
			<tr>
				<th width="20"><?php echo form_checkbox(array('name' => 'action_to_all', 'class' => 'check-all')) ?></th>
				<th>Agent Name</th>
				<th class="collapse">Agent Code</th>
				<th class="collapse">Type</th>
				<th class="collapse">Zone</th>
				<th class="collapse">Date Added</th>
				<th class="collapse">Added by</th>
				<th><?php echo lang('agent:status_label') ?></th>
				<th class="collapse"><?php echo lang('global:actions') ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($agent as $post) : ?>
				<tr>
					<td><?php echo form_checkbox('action_to[]', $post->id) ?></td>
					<td><?php echo $post->name ?></td>
					<td><?php echo $post->agent_code ?></td>
					<td><?php echo ($post->agent_type) ?  $post->agent_type : 'Not Set'?></td>
					<td class="collapse"><?php echo $post->zone ?></td>
					<td class="collapse"><?php echo format_date($post->created_on) ?></td>
					<td class="collapse">
			<?php echo $this->ion_auth->get_user($post->added_by)->username ?>
					</td>
					<td><?php echo lang('agent:'.$post->status.'_label') ?></td>
					<td>
						<a href="<?php echo site_url('admin/agent/invoice/' . $post->id) ?>" title="<?php echo lang('global:edit')?>" class="button" rel="modal-large">Generate Invoice</a>
						
						<a href="<?php echo site_url('admin/agent/edit/' . $post->id) ?>" title="<?php echo lang('global:edit')?>" class="button"><?php echo lang('global:edit')?></a>
						
						<a href="<?php echo site_url('admin/agent/delete/' . $post->id) ?>" title="<?php echo lang('global:delete')?>" class="button confirm"><?php echo lang('global:delete')?></a>
					</td>
				</tr>
			<?php endforeach ?>
		</tbody>
	</table>

	<?php $this->load->view('admin/partials/pagination') ?>

	<br>

	<div class="table_action_buttons">
		<?php $this->load->view('admin/partials/buttons', array('buttons' => array('delete', 'publish'))) ?>
	</div>