<div class="full">
	<section class="title">
		<h4>Editions on <?php echo $product->product_title ?></h4>
	</section>
	<section class="item">
		<div class="content">
<table cellspacing="0">
		<thead>
			<tr>
				<th class="collapse">Volume</th>
				<th class="collapse">Edition</th>
				<th class="collapse">Quantity</th>
				<th class="collapse">Date Added</th>
				<th class="collapse">Date Modified</th>
				<th class="collapse"><?php echo lang('global:actions') ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($editions as $post) : ?>
				<tr>
					<td><?php echo $post->vol_no ?></td>
					<td><?php echo $post->edition_no ?></td>
					<td ><?php echo $post->quantity ?></td>
					<td><?php echo format_date($post->date_added) ?></td>
					<td><?php echo format_date($post->date_modified) ?></td>
					<td style="padding-top:10px;">
<a href="<?php echo site_url('admin/product/edit_edition/' . $post->id) ?>" title="Edit Prodcut Editions" class="button" rel="modal-large">Edit</a>
						
<a href="<?php echo site_url('admin/product/edition_delete/' . $post->id) ?>" title="<?php echo lang('global:delete')?>" class="button confirm">Delete</a>
					</td>
				</tr>
			<?php endforeach ?>
		</tbody>
	</table>

	<?php $this->load->view('admin/partials/pagination') ?>
	</div>
	</section>
</div>