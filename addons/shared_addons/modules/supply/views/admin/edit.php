<section class="title">
<h4>
Editing supply for:&nbsp;<span class="red"><?php echo $agent->name?></span>&nbsp;&nbsp;&nbsp;
Code:&nbsp;<span class="red"><?php echo $agent->agent_code?></span>&nbsp;&nbsp;&nbsp;
Product:&nbsp;<span class="red"><?php echo $product->short_title;?></span>&nbsp;&nbsp;&nbsp;
Volume:&nbsp;<span class="red"><?php echo $post->volume;?></span>&nbsp;&nbsp;&nbsp;
Edition:&nbsp;<span class="red"><?php echo $post->edition;?></span>
</h4>
</section>

<section class="item">
<div class="content">
<?php $attributes = array('id' => 'edit-supply');?>
<?php echo form_open_multipart('', $attributes) ?>
<?php if($post->remitted_status == 1) $readonly = ' readonly="readonly"'; else $readonly = '';?>
	<div class="form_inputs" id="">
		<fieldset>
			<ul>
			<li>
			<label for="supplied">Original Supply</label>
			<div class="input"><?php echo form_input('supplied', $post->supplied, 'id="supplied"'.$readonly);?></div>
			</li>
			
			<li>
			<label for="returned">1st Unsold</label>
			<div class="input"><?php echo form_input('returned', $post->returned);?></div>
			</li>
			
			<li>
			<label for="add_returned">2nd Unsold</label>
			<div class="input"><?php echo form_input('add_returned', $post->add_returned, 'id="add_returned"');?></div>
			</li>
			
			<li>
			<label for="s_supplied">Short Supplied</label>
			<div class="input"><?php echo form_input('s_supplied', $post->s_supplied);?></div>
			</li>
			
			
			
			<li>
			<label for="type">Type</label>
<div class="input"><?php echo form_dropdown('type', array('credit'=>'Credit', 'booking'=>'Booking'), $post->type, 'id="type"');?></div>
			</li>
			
			<li>
			<label for="discount">Discount {From previous booking - Booking agents only}</label>
			<div class="input"><?php echo form_input('discount', $post->discount, 'id="discount"');?></div>
			</li>
			
			<?php if($this->current_user->group === 'admin'):?>
			<li>
			<label for="paid">Amount Paid {Amount Due &#x2192; <?php echo $post->total;?>}</label>
			<div class="input"><?php echo form_input('paid', $post->paid, 'id="paid"');?></div>
			</li>
			<?php endif;?>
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
var sup_type = $("select[name=type]").val();
var disc = $("#discount");
if(sup_type === 'credit') disc.hide(); else disc.show();

$("select[name=type]").on('change', function(){
if($(this).val() === 'credit') disc.hide(); else disc.show();
});

$.validator.addMethod('lessThan', function(value, element, param){
    if (this.optional(element)) return true;
    var i = parseInt(value);
    var j = parseInt($(param).val());
	if(i != 0 && j != 0) return j >= i; else return true;
}, "Unsold cannot be more than supply");

// validate signup form on keyup and submit
		$("#edit-supply").validate({
			rules: {
				supplied: {
				required: true,
				min: 1,
				digits: true,
				},
				returned: {
				required: true,
				min: 0,
				digits: true,
				lessThan:"#supplied"
				},
				s_supplied: {
				required: true,
				min: 0,
				digits: true,
				lessThan:"#supplied"
				},
				discount: {
				required: true,
				min: 0,
				digits: true
				},
				add_returned: {
				required: true,
				min: 0,
				digits: true,
				lessThan:"#supplied"
				},
			},
		messages: {
			
			}
		})
</script>