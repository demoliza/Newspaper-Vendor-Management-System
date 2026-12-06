	<table cellspacing="0">
		<thead>
			<tr>
			<th><?php echo form_checkbox(array('name' => 'action_to_all', 'class' => 'check-all')) ?></th>
				<th class="collapse">Agent</th>
				<th class="collapse">Code</th>
				<th class="collapse">Product</th>
				<th class="collapse">Supply Type</th>
				<th class="collapse">Volume</th>
				<th class="collapse">Edition</th>
				<th colspan="2" class="collapse">Amount</th>
				<!--<th class="collapse">Action</th>-->
			</tr>
		</thead>
		<tbody>
			<?php foreach ($debtors as $post): ?>
				<tr>
	<td><?php echo form_checkbox('action_to[]', $post->id, false, 'class="check"') ?></td>
	<td><?php echo $post->name ?></td>
	<td class="code"><?php echo $post->agent_code ?></td>
	<td><?php echo $post->short_title ?></td>
	<td><?php echo $post->type ?></td>
	<td><?php echo $post->vol_no ?></td>
	<td><?php echo $post->edition_no ?></td>
	<td><?php echo '&#8358;'.number_format($post->o_total - $post->paid, 2) ?></td>
		<td style="padding-top:10px;">
		<?php $atts = array(
              'width'      => '500',
              'height'     => '300',
              'scrollbars' => 'yes',
              'status'     => 'yes',
              'resizable'  => 'yes',
              'screenx'    => '500',
              'screeny'    => '250',
			  'window_name' => '_blank'
            );?>
<?php //echo anchor_popup('admin/invoice/debt_print/' . $post->id, 'Print Receipt', $atts) ?>

<!--<a href="<?php //echo site_url('admin/invoice/clear_debt/' . $post->id) ?>" title="Clear Debt" class="button clear">Clear</a>-->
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
				<td colspan="7">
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
		<button rel="modal-large" type="submit" class="btn blue">Print Receipt</button>
	</div>	
<style>
span.red{
color:red;
font-weight:bolder;
}
</style>
<script>
/* $('.clear').on('click', function(){
	if(confirm('Are you sure you want to clear this debt?')) return true;else return false;
});

$('.check').on('change', function(event){
 var arr = $(".check:checked").map(function() {
   return $(this).closest('tr').find('.code').text();
 }).get(); 
 var sorted_arr = arr.sort(); 
 var results = [];
 for (var i = 0; i < arr.length - 1; i++) {
    if (sorted_arr[i + 1] == sorted_arr[i]) {
        results.push(sorted_arr[i]);
    }
 }
 console.log(results);
 if(results.length >0){
  alert('value is already checked')
 }
});*/
</script>