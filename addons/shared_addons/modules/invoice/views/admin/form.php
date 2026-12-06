<section class="title">
	<h4>Add Supply</h4>
</section>

<section class="item">
<div class="content">
<?php $attributes = array('id' => 'supply');?>
<?php echo form_open_multipart('', $attributes) ?>
<fieldset id="filters">
		<ul>
			<li class="">
      
        		<span style="margin:0 50px 0 50px;">
<?php echo form_dropdown('agent', array(''=>'--Select Agent--') + $agents, $post->agent, 'id="agent"') ?>					</span>
				
        		<span style="margin-right:50px;">
<?php echo form_dropdown('product', array('--Select Product--') + $products, $post->product, 'id="product"') ?></span>
				
        		<?php echo form_dropdown('volume', array(''=>'--Select Volume--'), $post->volume, 'id="volume"') ?>
    		</li>
			
			<li class="">
        		
    		</li>
		</ul>
</fieldset>

<div class="form_inputs" id="">
		<fieldset>
			<ul>
	<li class="even">
	<div class="input">
	<label class="left-margin" for="e1">Edition</label>
	<?php echo form_input('e1', '', 'class="distinct sinput" id="e1"') ?>
	
	<label class="left-margin" for="q1">Quantity</label>
	<?php echo form_input('q1', '', 'class="sinput" id="q1"') ?>
	</div>
	<li>
	
	<li class="odd">
	<div class="input">
	<label class="left-margin" for="e2">Edition</label>
	<?php echo form_input('e2', '', 'class="distinct sinput" id="e2"') ?>
	
	<label class="left-margin" for="q2">Quantity</label>
	<?php echo form_input('q2', '', 'class="sinput" id="q2"') ?>
	</div>
	<li>
	
	<li class="odd">
	<div class="input">
	<label class="left-margin" for="e3">Edition</label>
	<?php echo form_input('e3', '', 'class="distinct sinput" id="e3"') ?>
	
	<label class="left-margin" for="q3">Quantity</label>
	<?php echo form_input('q3', '', 'class="sinput" id="q3"') ?>
	</div>
	<li>
	
	<li class="even">
	<div class="input">
	<label class="left-margin" for="e4">Edition</label>
	<?php echo form_input('e4', '', 'class="distinct sinput" id="e4"') ?>
	
	<label class="left-margin" for="q4">Quantity</label>
	<?php echo form_input('q4', '', 'class="sinput" id="q4"') ?>
	</div>
	<li>
	
	<li class="even">
	<div class="input">
	<label class="left-margin" for="e5">Edition</label>
	<?php echo form_input('e5', '', 'class="distinct sinput" id="e5"') ?>
	
	<label class="left-margin" for="q5">Quantity</label>
	<?php echo form_input('q5', '', 'class="sinput" id="q5"') ?>
	</div>
	<li>
	
	<li class="even">
	<div class="input">
	<label class="left-margin" for="e6">Edition</label>
	<?php echo form_input('e6', '', 'class="distinct sinput" id="e6"') ?>
	
	<label class="left-margin" for="q6">Quantity</label>
	<?php echo form_input('q6', '', 'class="sinput" id="q6"') ?>
	</div>
	<li>
	
	<li class="even">
	<div class="input">
	<label class="left-margin" for="e7">Edition</label>
	<?php echo form_input('e7', '', 'class="distinct sinput" id="e7"') ?>
	
	<label class="left-margin" for="q7">Quantity</label>
	<?php echo form_input('q7', '', 'class="sinput" id="q7"') ?>
	</div>
	<li>
	
		</ul>
	</fieldset>
</div>

<div class="buttons">
	<?php $this->load->view('admin/partials/buttons', array('buttons' => array('save_exit', 'cancel'))) ?>
</div>

<?php echo form_close() ?>

</div>
</section>

<script>
$().ready(function() {
var p = $("select[name=product]").val();
if (p != '')
	{
		var form_data = { product_id: p };
  
					$.ajax({
						dataType: 'html',
						type: "POST",
						data: form_data,
						url: SITE_URL + 'admin/supply/product_volumes',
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
	
	
$(".sinput").on('keyup', function() {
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
						url: SITE_URL + 'admin/supply/product_volumes',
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

jQuery.validator.addMethod("notEqualToGroup", function(value, element, options) {
		var elems = $(element).parents('form').find(options[0]);
		
		var valueToCompare = value;
		
		var matchesFound = 0;
		
		jQuery.each(elems, function(){
		thisVal = $(this).val();
		if(thisVal == valueToCompare){
		matchesFound++;
		}
		});
		// count should be either 0 or 1 max
		if(this.optional(element) || matchesFound <= 1) {
				//elems.removeClass('error');
				return true;
			} else {
				//elems.addClass('error');
			}
}, $.validator.format("Duplicate found."));

		// validate signup form on keyup and submit
		$("#supply").validate({
			rules: {
			agent_chzn: "required",
				e1: {
				required: true,
				min: 1,
				notEqualToGroup: ['.distinct'],
				remote: {
				url: "ajax/valid_edition",
				type: "post",
				data: {
				product_id: function() {
				return $( "#product" ).val();
				},
				volume: function() {
				return $( "#volume" ).val();
				},
				edition_no: function() {
				return $( "#e1" ).val();
				}
				}}
				},
				e2: {
					required:function(element) {
					return $("#q2").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#q2").val() != '';
					}
					},
					notEqualToGroup: ['.distinct'],
					remote: {
				url: "ajax/valid_edition",
				type: "post",
				data: {
				product_id: function() {
				return $( "#product" ).val();
				},
				volume: function() {
				return $( "#volume" ).val();
				},
				edition_no: function() {
				return $( "#e2" ).val();
				}
				}}
				},
				e3: {
					required:function(element) {
				return $("#q3").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#q3").val() != '';
					}
					},
					notEqualToGroup: ['.distinct'],
					remote: {
				url: "ajax/valid_edition",
				type: "post",
				data: {
				product_id: function() {
				return $( "#product" ).val();
				},
				volume: function() {
				return $( "#volume" ).val();
				},
				edition_no: function() {
				return $( "#e3" ).val();
				}
				}}
				},
				e4: {
					required:function(element) {
				return $("#q4").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#q4").val() != '';
					}
					},
					notEqualToGroup: ['.distinct'],
					remote: {
				url: "ajax/valid_edition",
				type: "post",
				data: {
				product_id: function() {
				return $( "#product" ).val();
				},
				volume: function() {
				return $( "#volume" ).val();
				},
				edition_no: function() {
				return $( "#e4" ).val();
				}
				}}
				},
				e5: {
					required:function(element) {
				return $("#q5").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#q5").val() != '';
					}
					},
					notEqualToGroup: ['.distinct'],
					remote: {
				url: "ajax/valid_edition",
				type: "post",
				data: {
				product_id: function() {
				return $( "#product" ).val();
				},
				volume: function() {
				return $( "#volume" ).val();
				},
				edition_no: function() {
				return $( "#e5" ).val();
				}
				}}
				},
				e6: {
					required:function(element) {
				return $("#q6").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#q6").val() != '';
					}
					},
					notEqualToGroup: ['.distinct'],
					remote: {
				url: "ajax/valid_edition",
				type: "post",
				data: {
				product_id: function() {
				return $( "#product" ).val();
				},
				volume: function() {
				return $( "#volume" ).val();
				},
				edition_no: function() {
				return $( "#e6" ).val();
				}
				}}
				},
				e7: {
					required:function(element) {
				return $("#q7").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#q7").val() != '';
					}
					},
					notEqualToGroup: ['.distinct'],
					remote: {
				url: "ajax/valid_edition",
				type: "post",
				data: {
				product_id: function() {
				return $( "#product" ).val();
				},
				volume: function() {
				return $( "#volume" ).val();
				},
				edition_no: function() {
				return $( "#e7" ).val();
				}
				}}
				},
				
				q1: {
					required: true,
					min: 1
				},
				q2: {
					required:function(element) {
				return $("#e2").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#e2").val() != '';
					}
					}
				},
				q3: {
					required:function(element) {
				return $("#e3").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#e3").val() != '';
					}
					}
				},
				q4: {
					required:function(element) {
				return $("#e4").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#e4").val() != '';
					}
					}
				},
				q5: {
					required:function(element) {
				return $("#e5").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#e5").val() != '';
					}
					}
				},
				q6: {
					required:function(element) {
				return $("#e6").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#e6").val() != '';
					}
					}
				},
				
				q7: {
					required:function(element) {
				return $("#e7").val() != '';
					},
					min: {
					param: 1,
					depends: function(element) {
					return $("#e7").val() != '';
					}
					}
				}
			
			},
			messages: {
				agent_chzn: "Please select an agent",
				e1: {
					required: "Required",
					min: "Invalid edition",
					remote: "This edition is not available"
				},
				e2: {
					required: "Required",
					min: "Invalid edition",
					remote: "This edition is not available"
				},
				e3: {
					required: "Required",
					min: "Invalid edition",
					remote: "This edition is not available"
				},
				e4: {
					required: "Required",
					min: "Invalid edition",
					remote: "This edition is not available"
				},
				e5: {
					required: "Required",
					min: "Invalid edition",
					remote: "This edition is not available"
				},
				e6: {
					required: "Required",
					min: "Invalid edition",
					remote: "This edition is not available"
				},
				e7: {
					required: "Required",
					min: "Invalid edition",
					remote: "This edition is not available"
				},
				q1: {
					required: "This field is required",
					min: "Quantity must be greater than zero"
				},
				
			}
		})
});
</script>
<style>
.form_inputs .input > input {
    min-width: 10px !important;
	width: 60px;
}
.left-margin{
margin-left:50px;
}

</style>