<section class="title">
<h4>
Editing collection for:&nbsp;<span class="red"><?php echo $agent->name?></span>&nbsp;&nbsp;&nbsp;
Code:&nbsp;<span class="red"><?php echo $agent->agent_code?></span>&nbsp;&nbsp;&nbsp;
Product:&nbsp;<span class="red"><?php echo $prod->short_title;?></span>&nbsp;&nbsp;&nbsp;
Volume:&nbsp;<span class="red"><?php echo $edition->vol_no;?></span>&nbsp;&nbsp;&nbsp;
Edition:&nbsp;<span class="red"><?php echo $edition->edition_no;?></span>
</h4>
</section>

<section class="item">
<div class="content">
<?php $attributes = array('id' => 'edit-coll');?>
<?php echo form_open_multipart('', $attributes) ?>

	<div class="form_inputs" id="">
		<fieldset>
			<ul>
			<li>
			<label for="title">Paid {Amount Due: <span class="red"><?php echo '&#8358;'.number_format($supply->total, 2);?></span>}</label>
			<div class="input"><?php echo form_input('amount', $post->amount, 'id="amount"');?></div>
			</li>
			</ul>
		</fieldset>
	</div>

<div class="buttons">
	<?php $this->load->view('admin/partials/buttons', array('buttons' => array('save_exit', 'save', 'cancel'))) ?>
</div>

<?php echo form_close() ?>

</div>
</section>
<style>
span.red{
color:red;
font-weight:bolder;
}
</style>
<script>
// validate signup form on keyup and submit
		$("#edit-coll").validate({
			rules: {
				amount: {
				required: true,
				min: 1,
				max: <?php echo $supply->total;?>,
				digits: true,
				},
			},
			messages: {
				
			}
		})
</script>