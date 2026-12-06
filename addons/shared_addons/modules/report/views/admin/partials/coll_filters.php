<fieldset id="filters">
	<legend><?php echo lang('global:filters') ?></legend>

	<?php echo form_open('', '', array('f_module' => $module_details['slug'])) ?>
		<ul>
			<li class="">
        		<span style="margin:0 20px 0 30px;">
<?php echo form_dropdown('agent', array(''=>'- Agent -') + $agents, '', 'id="agent"') ?>				</span>

			<span style="margin:0 20px 0 20px;">
<?php echo form_dropdown('cashier', array(''=>'- Cashier -') + $cashiers, '', 'id="cashier"') ?>
			</span>
			
			<span style="margin:0 20px 0 20px;">
<?php echo form_dropdown('product', array(''=>'- Product -') + $products, '', 'id="product"') ?>
			</span>
			
			<span style="margin:0 20px 0 15px;">
<?php echo form_dropdown('volume', array(''=>'- Volume -'), '', 'id="volume"') ?>
			</span>
				
				<span style="margin-right:15px;">
<?php echo form_dropdown('coll_type', array(''=>'- Type -', 'i'=>'Invoice', 'd'=>'Debt'), '', 'id="coll_type"') ?>
				</span>
    		</li>
			
			<li>
				<span>
				<?php echo form_input('edition', '', 'placeholder="Edition 1" id="edition" style="width: 52px;" class="edition"') ?>
				</span>
				
				<span>
				<?php echo form_input('editionx', '', 'placeholder="Edition 2" id="editionx" style="width: 52px;" class="editionx"') ?>
				</span>
				
				<span>
				<?php echo form_input('date', '', 'placeholder="Select Date" id="datepicker" style="width: 100px;" class="date"') ?>
				</span>
			</li>
			
			<li class="">
				<?php echo anchor(current_url() . '#', 'Reset', 'class="button cancel"') ?>
			</li>
		</ul>
	<?php echo form_close() ?>
</fieldset>
<style>
#coll_type{
width:102px!important;
}
#cashier{
width:95px!important;
}
#product{
width:95px!important;
}
#volume{
width:95px!important;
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