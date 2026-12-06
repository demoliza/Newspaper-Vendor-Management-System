	<table cellspacing="0">
		<thead>
			<tr>
				<th width="20">
	<?php echo form_checkbox(array('name' => 'action_to_all', 'class' => 'check-all')) ?></th>
				<?php
				if($this->current_user->group == 'admin'):
				?>
				<th class="collapse">Deleted By</th>
				<?php endif?>
				<th class="collapse">Agent</th>
				<th class="collapse">Zone</th>
				<th class="collapse">Type</th>
				<th class="collapse">Product</th>
				<th class="collapse">Volume</th>
				<th class="collapse">Edition</th>
				<th class="collapse">Total Supplied</th>
				<th class="collapse">Short Supplied</th>
				<th class="collapse">Discount</th>
				<th class="collapse">1st Unsold</th>
				<th class="collapse">2nd Unsold</th>
				<th class="collapse">Amount Due</th>
				<th class="collapse">Paid</th>
				<th class="collapse">Date</th>
				<th style="width:200px;"><?php echo lang('global:actions') ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($supply as $post): ?>
	<?php $total_supplied = $post->supplied - $post->s_supplied;?>
	<?php //$total_returned = ($post->returned + $post->add_returned) ;?>
				<tr>
					<td<?php echo($post->deleted_status == 1) ? ' style="background-color: red;"' : '' ?>><?php echo form_checkbox('action_to[]', $post->id) ?></td>
					<?php if($this->current_user->group == 'admin'):?>
					<?php if($post->deleted_by):?>
						<td><?php echo $this->ion_auth->get_user($post->deleted_by)->username ?></td>
					<?php else:?>
					<td>--</td>
					<?php endif?>
					<?php endif?>
<td<?php echo($post->additional_status == 1) ? ' style="background-color: yellow;"' : '' ?>><?php echo $post->name ?></td>
					<td><?php echo $post->zone ?></td>
					<td><?php echo ($post->type =='booking') ? 'B' : 'C' ?></td>
					<td><?php echo $post->short_title ?></td>
					<td><?php echo $post->vol_no ?></td>
					<td><?php echo $post->edition_no ?></td>
					<td><?php echo $total_supplied ?></td>
					<td><?php echo $post->s_supplied ?></td>
					<td><?php echo $post->discount ?></td>
					<td><?php echo $post->returned ?></td>
					<td><?php echo $post->add_returned ?></td>
	<td><?php echo '&#8358;'.number_format($post->total, 2) ?></td>
					<td><?php echo '&#8358;'.number_format($post->paid, 2) ?></td>
					<td><?php echo format_date($post->created, 'd-M-Y') ?></td>
					<td class="collapse">
						<a href="<?php echo site_url('admin/supply/edit/' . $post->id) ?>" title="<?php echo lang('global:edit')?>" class="button" rel="modal-large"><?php echo lang('global:edit')?></a>
						<a href="<?php echo site_url('admin/supply/delete/' . $post->id) ?>" title="<?php echo lang('global:delete')?>" class="button confirm"><?php echo lang('global:delete')?>
						</a>
					</td>
				</tr>
			<?php endforeach ?>
			<tr>
				<td><span class="red">Total:</span></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td>
<span class="red"><?php echo number_format($sumtotal->sumsupplied) ?></span>
				</td>
				<td>
<span class="red"><?php echo number_format($sumtotal->ssupplied) ?></span>
				</td>
				<td>
<span class="red"><?php echo number_format($sumtotal->discount) ?></span>
				</td>
				<td>
<span class="red"><?php echo number_format($sumtotal->f_unsold) ?></span>
				</td>
				<td>
<span class="red"><?php echo number_format($sumtotal->s_unsold) ?></span>
				</td>
				<td>
		<span class="red"><?php echo '&#8358;'.number_format($sumtotal->sumtotal, 2) ?></span>
				</td>
				<td>
		<span class="red"><?php echo '&#8358;'.number_format($sumtotal->paidtotal, 2) ?></span>
				</td>
				<td colspan="2"></td>
				</tr>
		</tbody>
	</table>

	<?php $this->load->view('admin/partials/pagination') ?>

	<br>

	<div class="table_action_buttons">
		<?php $this->load->view('admin/partials/buttons', array('buttons' => array('delete'))) ?>
	</div>	
<style>
span.red{
color:red;
font-weight:bolder;
}
</style>