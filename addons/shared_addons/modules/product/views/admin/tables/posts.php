	<table cellspacing="0">
		<thead>
			<tr>
				<th width="20"><?php echo form_checkbox(array('name' => 'action_to_all', 'class' => 'check-all')) ?></th>
				<th>Product title</th>
		<th class="collapse">Product short title</th>
<th class="collapse">Price</th>
				<th class="collapse">Circulation days</th>
				<th class="collapse">Status</th>
				<th class="collapse"><?php echo lang('global:actions') ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($product as $post) : ?>
				<tr>
					<td><?php echo form_checkbox('action_to[]', $post->id) ?></td>
					<td><?php echo $post->product_title ?></td>
					<td><?php echo $post->short_title ?></td>
<td><?php echo '&#8358;'.$post->product_price ?></td>
					<td class="collapse"><?php echo $post->circulation_days ?></td>
					<td><?php echo lang('product:'.$post->product_status.'_label') ?></td>
					<td style="padding-top:10px;">
						<a href="<?php echo site_url('admin/product/editions/' . $post->id) ?>" title="View Prodcut Editions" class="button" rel="modal-large">Editions</a>
						
						<a href="<?php echo site_url('admin/product/add_edition/' . $post->id) ?>" title="Add Product Editions" class="button" rel="modal-large">Add Edition</a>
						
						<a href="<?php echo site_url('admin/product/edit/' . $post->id) ?>" title="<?php echo lang('global:edit')?>" class="button" rel="modal-large"><?php echo lang('global:edit')?></a>
						
						<a href="<?php echo site_url('admin/product/delete/' . $post->id) ?>" title="<?php echo lang('global:delete')?>" class="button confirm"><?php echo lang('global:delete')?></a>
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