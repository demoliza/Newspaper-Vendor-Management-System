<section class="title">
<h4>
Generate invoice for:&nbsp;<span class="red"><?php echo $agent->name?></span>&nbsp;&nbsp;&nbsp;
Code:&nbsp;<span class="red"><?php echo $agent->agent_code?></span>
</h4>
</section>
<?php echo form_open('') ?>
<table cellspacing="0">
		<thead>
			<tr>
<th><?php echo form_checkbox(array('name' => 'action_to_all', 'class' => 'check-all')) ?></th>
				<th>Product</th>
				<th>Type</th>
				<th class="collapse">Volume</th>
				<th class="collapse">Edition</th>
				<th class="collapse">Quantity</th>
				<th class="collapse">Unsold</th>
				<th class="collapse">Discount</th>
				<th class="collapse">Amount Due</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($invoice as $post): ?>
				<tr>
			<td><?php echo form_checkbox('action_to[]', $post->id) ?></td>
			<td class="collapse"><?php echo $post->short_title ?></td>
			<td class="collapse"><?php echo ($post->type =='booking') ? 'B' : 'C' ?></td>
			<td class="collapse"><?php echo $post->vol_no ?></td>
			<td class="collapse"><?php echo $post->edition_no ?></td>
			<td class="collapse"><?php echo ($post->supplied - $post->s_supplied) ?></td>
			<td class="collapse"><?php echo ($post->returned + $post->add_returned) ?></td>
			<td class="collapse"><?php echo $post->discount ?></td>
			<td class="collapse"><?php echo '&#8358;'.number_format($post->total, 2) ?></td>
				</tr>
			<?php endforeach ?>
		</tbody>
	</table>
	<br>
	<div class="table_action_buttons">
	<?php $this->load->view('admin/partials/buttons', array('buttons' => array('generate'))) ?>
	</div>
	<?php echo form_close()?>
<script>
// Check all checkboxes in container table or grid
		$(".check-all").live('click', function () {
			var check_all		= $(this),
				all_checkbox	= $(this).is('.grid-check-all')
					? $(this).parents(".list-items").find(".grid input[type='checkbox']")
					: $(this).parents("table").find("tbody input[type='checkbox']");

			all_checkbox.each(function () {
				if (check_all.is(":checked") && ! $(this).is(':checked'))
				{
					$(this).click();
				}
				else if ( ! check_all.is(":checked") && $(this).is(':checked'))
				{
					$(this).click();
				}
			});

			// Check all?
			$(".table_action_buttons .btn").prop('disabled', false);
		});

		// Table action buttons start out as disabled
		$(".table_action_buttons .btn").prop('disabled', true);

		// Enable/Disable table action buttons
		$('input[name="action_to[]"], .check-all').live('click', function () {

			if( $('input[name="action_to[]"]:checked, .check-all:checked').length >= 1 ){
				$(".table_action_buttons .btn").prop('disabled', false);
			} else {
				$(".table_action_buttons .btn").prop('disabled', true);
			}
		});
</script>
<style>
span.red{
color:red;
font-weight:bolder;
}
</style>