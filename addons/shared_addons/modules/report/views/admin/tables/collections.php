	<table cellspacing="0">
		<thead>
			<tr>
				<th class="collapse">Agent</th>
				<th class="collapse">Code</th>
				<th class="collapse">Product</th>
				<th class="collapse">Volume</th>
				<th class="collapse">Edition</th>
				<th class="collapse">Amount</th>
				<th class="collapse">Type</th>
				<th class="collapse">Cashier</th>
				<th class="collapse">Date</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($collections as $post): ?>
				<tr>
	<td><?php echo $post->name ?></td>
	<td><?php echo $post->agent_code ?></td>
	<td><?php echo $post->short_title ?></td>
	<td><?php echo $post->vol_no ?></td>
	<td><?php echo $post->edition_no ?></td>
	<td><?php echo '&#8358;'.number_format($post->amount, 2) ?></td>
	<td><?php echo ($post->c_type == 'i') ? 'Invoice' : 'Debt' ?></td>
	<td><?php echo $this->ion_auth->get_user($post->cashier_id)->display_name ?></td>
	<td><?php echo format_date('d-M-Y', $post->date_added) ?></td>
			</tr>
			<?php endforeach ?>
			<tr>
				<td><span class="red">Total:</span></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td>
				<span class="red"><?php echo '&#8358;'.number_format($sumtotal->amount, 2) ?></span>
				</td>
				<td colspan="3"></td>
			</tr>
		</tbody>
	</table>

	<?php $this->load->view('admin/partials/pagination') ?><br>
<style>
span.red{
color:red;
font-weight:bolder;
}
</style>