<fieldset id="filters">
	<legend><?php echo lang('global:filters') ?></legend>

	<?php echo form_open('', '', array('f_module' => $module_details['slug'])) ?>
		<ul>
			<li class="">
        		<span style="margin:0 20px 0 30px;">
<?php echo form_dropdown('agent', array(''=>'- Agent -') + $agents, '', 'id="agent"') ?>				</span>

			
			<span style="margin:0 20px 0 20px;">
<?php echo form_dropdown('product', array(''=>'- Product -') + $products, '', 'id="product"') ?>
			</span>
			
			<span style="margin:0 20px 0 20px;">
<?php echo form_dropdown('type', array(''=>'- Supply Type -', 'booking'=>'Booking', 'credit'=>'Credit'), '', 'id="type"') ?>
			</span>
			
			<span style="margin:0 20px 0 15px;">
<?php echo form_dropdown('volume', array(''=>'- Volume -'), '', 'id="volume"') ?>
			</span>
    		</li>
			
			<li>
				<span>
				<?php echo form_input('edition', '', 'placeholder="Edition 1" id="edition" style="width: 52px;" class="edition"') ?>
				</span>
				
				<span>
				<?php echo form_input('editionx', '', 'placeholder="Edition 2" id="editionx" style="width: 52px;" class="editionx"') ?>
				</span>
				
			</li>
			
			<li class="">
				<?php echo anchor(current_url() . '#', 'Reset', 'class="button cancel"') ?>
			</li>
		</ul>
	<?php echo form_close() ?>
</fieldset>
<style>
#product{
width:102px!important;
}
#volume{
width:102px!important;
}
</style>
<script>
$("#edition").on('keyup', function() {
  $(this).removeData("previousValue");
  this.value = this.value.replace(/[^0-9]/g,'');
  this.value = this.value.replace(/^[0]+/g,'');
});

$("select[name=product]").change(function() {

  var product = $(this).val();
  
	if (product != '')
	{
		var form_data = { product_id: product };
  
					$.ajax({
						dataType: 'html',
						type: "POST",
						data: form_data,
						url: SITE_URL + 'admin/supply/search_volumes',
						cache: false,
						success: function (response)
						{
							var $select = $('select[name=volume]');
							
							$select.empty();
								
							$select.append(response);
					
							$select.trigger("liszt:updated");
						}
				});
	}
});
</script>