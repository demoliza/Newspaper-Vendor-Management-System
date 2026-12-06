<fieldset id="filters">
	<legend><?php echo lang('global:filters') ?></legend>

	<?php echo form_open('', '', array('f_module' => $module_details['slug'])) ?>
		<ul>
			<li class="">
      
        		<span style="margin:0 30px 0 30px;">
<?php echo form_dropdown('agent', array(''=>'- Agent -') + $agents, '', 'id="agent"') ?></span>
				
        		<span style="margin-right:20px;">
<?php echo form_dropdown('zone', array('- Zone -') + $zones, '', 'id="zone"') ?></span>

<span style="margin-right:20px;">
<?php echo form_dropdown('product', array('- Product -') + $products, '', 'id="product"') ?></span>
				<span style="margin-right:20px;">
        		<?php echo form_dropdown('volume', array(''=>'- Vol -'), '', 'id="volume"') ?>
				</span>
				
				<span style="margin-right:20px;">
 <?php echo form_dropdown('type', array(''=>'- Type -', 'booking'=>'Booking', 'credit'=>'Credit'), '', 'id="type"') ?>
				</span>
				
				<?php
				if($this->current_user->group == 'admin'):
				?>
					<span style="margin-right:20px;">
					<?php echo form_dropdown('deleted', array(''=>'- Deleted Status-', 0=>'All', 1=>'Deleted'), '', 'id="deleted"') ?>
					</span>
				<?php endif;
				?>
				
				
    		</li>
			
			<li>
				<span>
				<?php echo form_input('edition', '', 'placeholder="Edition" id="edition" style="width: 50px;"') ?>
				</span>
				
				<span>
				<?php echo form_input('date', '', 'placeholder="Date added" id="datepicker" style="width: 95px;" class="date"') ?>
				</span>
				
				<span>
				<?php echo form_input('date_managed', '', 'placeholder="Date Managed" class="datepicker" style="width: 95px;" class="date-managed"') ?>
				</span>
			</li>
			
			<li class="">
				<?php echo anchor(current_url() . '#', 'Reset', 'class="button cancel"') ?>
			</li>
		</ul>
	<?php echo form_close() ?>
</fieldset>
<style>
#agent_chzn{
width:150px!important;
}
#volume_chzn{
width:102px!important;
}
#product_chzn{
width:102px!important;
}
#type_chzn{
width:102px!important;
}
#zone_chzn{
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