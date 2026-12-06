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
		
<label style="margin-left:50px;color:red;" for="additional_status">Tick if additional?</label>	
	<?php echo form_checkbox('additional_status', 1, FALSE, 'id="additional"'); ?>
    		</li>
			
			<li class="">
        		
    		</li>
		</ul>
</fieldset>

<div class="form_inputs" id="">
		<fieldset>
		<div id="debt"></div>
			<ul>
	<li class="even">
	<div class="input">
	<label class="left-margin" for="e1">Edition</label>
	<?php echo form_input('e1', '', 'class="distinct sinput" id="e1"') ?>
	
	<label class="left-margin" for="q1">Quantity</label>
	<?php echo form_input('q1', '', 'class="sinput" id="q1"') ?>
	
	<label class="left-margin" for="d1">Discount</label>
	<?php echo form_input('d1', '', 'class="sinput" id="d1"') ?>
	</div>
	<li>
	
	<li class="odd">
	<div class="input">
	<label class="left-margin" for="e2">Edition</label>
	<?php echo form_input('e2', '', 'class="distinct sinput" id="e2"') ?>
	
	<label class="left-margin" for="q2">Quantity</label>
	<?php echo form_input('q2', '', 'class="sinput" id="q2"') ?>
	
	<label class="left-margin" for="d2">Discount</label>
	<?php echo form_input('d2', '', 'class="sinput" id="d2"') ?>
	</div>
	<li>
	
	<li class="odd">
	<div class="input">
	<label class="left-margin" for="e3">Edition</label>
	<?php echo form_input('e3', '', 'class="distinct sinput" id="e3"') ?>
	
	<label class="left-margin" for="q3">Quantity</label>
	<?php echo form_input('q3', '', 'class="sinput" id="q3"') ?>
	
	<label class="left-margin" for="d3">Discount</label>
	<?php echo form_input('d3', '', 'class="sinput" id="d3"') ?>
	</div>
	<li>
	
	<li class="even">
	<div class="input">
	<label class="left-margin" for="e4">Edition</label>
	<?php echo form_input('e4', '', 'class="distinct sinput" id="e4"') ?>
	
	<label class="left-margin" for="q4">Quantity</label>
	<?php echo form_input('q4', '', 'class="sinput" id="q4"') ?>
	
	<label class="left-margin" for="d4">Discount</label>
	<?php echo form_input('d4', '', 'class="sinput" id="d4"') ?>
	</div>
	<li>
	
	<li class="even">
	<div class="input">
	<label class="left-margin" for="e5">Edition</label>
	<?php echo form_input('e5', '', 'class="distinct sinput" id="e5"') ?>
	
	<label class="left-margin" for="q5">Quantity</label>
	<?php echo form_input('q5', '', 'class="sinput" id="q5"') ?>
	
	<label class="left-margin" for="d5">Discount</label>
	<?php echo form_input('d5', '', 'class="sinput" id="d5"') ?>
	</div>
	<li>
	
	<li class="even">
	<div class="input">
	<label class="left-margin" for="e6">Edition</label>
	<?php echo form_input('e6', '', 'class="distinct sinput" id="e6"') ?>
	
	<label class="left-margin" for="q6">Quantity</label>
	<?php echo form_input('q6', '', 'class="sinput" id="q6"') ?>
	
	<label class="left-margin" for="d6">Discount</label>
	<?php echo form_input('d6', '', 'class="sinput" id="d6"') ?>
	</div>
	<li>
	
	<li class="even">
	<div class="input">
	<label class="left-margin" for="e7">Edition</label>
	<?php echo form_input('e7', '', 'class="distinct sinput" id="e7"') ?>
	
	<label class="left-margin" for="q7">Quantity</label>
	<?php echo form_input('q7', '', 'class="sinput" id="q7"') ?>
	
	<label class="left-margin" for="d7">Discount</label>
	<?php echo form_input('d7', '', 'class="sinput" id="d7"') ?>
	</div>
	<li>
	
		</ul>
	</fieldset>
</div>

<div class="buttons">
	<?php $this->load->view('admin/partials/buttons', array('buttons' => array('save', 'cancel'))) ?>
</div>

<?php echo form_close() ?>

</div>
</section>

<script>
$().ready(function() {
var p = $("select[name=product]").val();
var isSuccess = false;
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

function addThousandsSeparator(input)
{
    var output = input
    if (parseFloat(input)) {
        input = new String(input);
        var parts = input.split(".");
        parts[0] = parts[0].split("").reverse().join("").replace(/(\d{3})(?!$)/g, "$1,").split("").reverse().join("");
        output = parts.join(".");
    }

    return output;
}

$("select[name=agent]").change(function() {

  var agent = $(this).val();
  
	if (product != '')
	{
		var agent_data = { agent_id: agent };
  
					$.ajax({
						dataType: 'html',
						type: "POST",
						data: agent_data,
						url: SITE_URL + 'admin/supply/agent_debt',
						cache: false,
						success: function (response)
						{
							var total = addThousandsSeparator(response);
							
							$("#debt").html('Debt: &#8358;'+total+'.00');
						}
				});
	}
});
	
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
$.validator.addMethod('lessThan', function(value, element, param){
    if (this.optional(element)) return true;
    var i = parseInt(value);
    var j = parseInt($(param).val());
	if(i != 0 && j != 0) return j >= i; else return true;
}, "Discount cannot be more than supply");

$.validator.addMethod("uniqueSupply", function(value, element) {
  if($('input#additional').prop('checked')) return true;
  $.ajax({
      url: "ajax/check_supply",
		type: "post",
		async: false,
		data: {
		product_id: function() {
			return $( "#product" ).val();
			},
		volume: function() {
			return $( "#volume" ).val();
			},
		edition_no: function() {
			return value;
			},
		agent_id: function() {
			return $( "#agent" ).val();
			}
	},
   success: function(msg)
   {
    isSuccess = msg === "true" ? true : false;
   }
 });
   return isSuccess;
 }, "Supply already given.");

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
				uniqueSupply:true,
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
					uniqueSupply:true,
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
					uniqueSupply:true,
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
					uniqueSupply:true,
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
					uniqueSupply:true,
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
					uniqueSupply:true,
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
					uniqueSupply:true,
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
				},
				
				d1:{
				digits:true,
				lessThan:"#q1"
				},
				d2:{
				digits:true,
				lessThan:"#q2"
				},
				d3:{
				digits:true,
				lessThan:"#q3"
				},
				d4:{
				digits:true,
				lessThan:"#q4"
				},
				d5:{
				digits:true,
				lessThan:"#q5"
				},
				d6:{
				digits:true,
				lessThan:"#q6"
				},
				d7:{
				digits:true,
				lessThan:"#q7"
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
#debt{
color:red;
position:absolute;
top:180px;
left:952px;
font-weight:bold;
}
</style>