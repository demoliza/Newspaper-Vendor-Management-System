	<table cellspacing="0">
		<thead>
			<tr>
				<th class="collapse">Agent</th>
				<th class="collapse">Code</th>
				<th class="collapse">Product</th>
				<th class="collapse">Volume</th>
				<th class="collapse">Edition</th>
				<th class="collapse">Amount</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($debtors as $post): ?>
				<tr>
	<td><?php echo $post->name ?></td>
	<td><?php echo $post->agent_code ?></td>
	<td><?php echo $post->short_title ?></td>
	<td><?php echo $post->vol_no ?></td>
	<td><?php echo $post->edition_no ?></td>
	<td><?php echo '&#8358;'.number_format($post->o_total - $post->paid, 2) ?></td>
				</tr>
			<?php endforeach ?>
			<tr>
				<td><span class="red">Total:</span></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td>
				<span class="red">
				<?php echo '&#8358;'.number_format($sumtotal->debttotal, 2) ?>
				</span>
				</td>
				</tr>
		</tbody>
	</table>

	<?php $this->load->view('admin/partials/pagination') ?>

	<br>

	<div class="table_action_buttons">
		<button type="submit" class="clear btn blue">Clear selected debts</button>
	</div>	
<style>
span.red{
color:red;
font-weight:bolder;
}
</style>
<script>
$('.clear').on('click', function(){
	if(confirm('Are you sure you want to clear this debt?')) return true;else return false;
});
</script>