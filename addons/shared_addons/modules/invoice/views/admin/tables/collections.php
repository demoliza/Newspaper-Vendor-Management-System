	<table cellspacing="0">
		<thead>
			<tr>
			<?php if($this->current_user->group === 'admin'):?>
				<th><?php echo form_checkbox(array('name' => 'action_to_all', 'class' => 'check-all')) ?></th>
			<?php endif;?>
				<th class="collapse">Agent</th>
				<th class="collapse">Code</th>
				<th class="collapse">Product</th>
				<th class="collapse">Volume</th>
				<th class="collapse">Edition</th>
				<th class="collapse">Amount</th>
				<th class="collapse">Type</th>
				<th class="collapse">Cashier</th>
				<th class="collapse">Date</th>
				<?php if($this->current_user->group === 'admin'):?>
				<th class="collapse">Action</th>
				<?php endif;?>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($collections as $post): ?>
				<tr>
	<?php if($this->current_user->group === 'admin' )://&&  $post->c_type !== 'd'?>
	<td><?php echo form_checkbox('action_to[]', $post->id) ?></td>
	<?php elseif($this->current_user->group === 'admin'): //&&  $post->c_type == 'd'?>
	<td></td>
	<?php endif;?>
	<td><?php echo $post->name ?></td>
	<td><?php echo $post->agent_code ?></td>
	<td><?php echo $post->short_title ?></td>
	<td><?php echo $post->vol_no ?></td>
	<td><?php echo $post->edition_no ?></td>
	<td><?php echo '&#8358;'.number_format($post->amount, 2) ?></td>
	<td><?php echo ($post->c_type == 'i') ? 'Invoice' : 'Debt' ?></td>
	<td><?php echo $this->ion_auth->get_user($post->cashier_id)->display_name ?></td>
	<td><?php echo format_date('d-M-Y', $post->date_added) ?></td>
	<?php if($this->current_user->group === 'admin'):// &&  $post->c_type !== 'd'?>
	<td>
	<a href="<?php echo site_url('admin/invoice/coll_edit/' . $post->id) ?>" title="Edit" class="button modal-large">Edit</a>
	<a href="<?php echo site_url('admin/invoice/coll_delete/' . $post->id) ?>" title="Are you sure you want to delete?" class="button confirm">Delete</a>
	</td>
	<?php endif;?>
			</tr>
			<?php endforeach ?>
			<tr>
				<td><span class="red">Total:</span></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td>
				<?php if($this->current_user->group !== 'admin'):?>
				<span class="red"><?php echo '&#8358;'.number_format($sumtotal->amount, 2) ?></span>
				<?php endif;?>
				</td>
				<td>
				<?php if($this->current_user->group === 'admin'):?>
				<span class="red"><?php echo '&#8358;'.number_format($sumtotal->amount, 2) ?></span>
				<?php endif;?>
				</td>
				<td colspan="<?php echo ($this->current_user->group === 'admin') ? 3 : 2 ?>"></td>
			</tr>
		</tbody>
	</table>

	<?php $this->load->view('admin/partials/pagination') ?><br>
	<?php if($this->current_user->group === 'admin'):?>
	<div class="table_action_buttons">
		<button type="submit" name="delete" class="clear btn red">Delete Selected Collections</button>
	</div>
	<?php endif;?>
<style>
span.red{
color:red;
font-weight:bolder;
}
</style>