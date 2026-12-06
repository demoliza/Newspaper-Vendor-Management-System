<section class="title">
<h4>
Invoice for:&nbsp;<span class="red"><?php echo $invoice_data[0]->name?></span>&nbsp;&nbsp;&nbsp;
Code:&nbsp;<span class="red"><?php echo $invoice_data[0]->agent_code?></span>
</h4>
</section>
<?php $attributes = array('id' => 'invoice', 'autocomplete'=>'off');?>
<?php echo form_open('', $attributes) ?>
<table cellspacing="0">
		<thead>
			<tr>
				<th>Product</th>
				<th class="collapse">Type</th>
				<th class="collapse">Volume</th>
				<th class="collapse">Edition</th>
				<th class="collapse">Unit Price</th>
				<th class="collapse">Quantity</th>
				<th class="collapse">Unsold</th>
				<th class="collapse">Discount</th>
				<th class="collapse">Amount Due</th>
				<th class="collapse">Paid</th>
				<th class="collapse"></th>
			</tr>
		</thead>
		<tbody>
			<?php $i = 0; foreach ($invoice_data as $post) : ++$i?>
				<tr>
			<td class="collapse"><?php echo $post->short_title ?></td>
			<td class="collapse"><?php echo ($post->type =='booking') ? 'B' : 'C' ?></td>
			<td class="collapse"><?php echo $post->vol_no ?></td>
			<td class="collapse"><?php echo $post->edition_no ?></td>
			<td class="collapse"><?php echo $post->unit_price ?></td>
			<td class="collapse"><?php echo ($post->supplied - $post->s_supplied) ?></td>
			<td class="collapse"><?php echo ($post->returned + $post->add_returned) ?></td>
			<td class="collapse"><?php echo $post->discount ?></td>
			<td class="collapse"><?php echo '&#8358;'.number_format($post->o_total, 2) ?></td>
			<td class="collapse">
			<?php if($invoice->approved == 'yes'): ?>
			<?php echo '&#8358;'.number_format($post->paid, 2) ?>
			<?php else:?>
<input type="text" name="paid_<?php echo $post->id ?>" value="<?php echo $post->paid ?>" class="paid" data-id="<?php echo $i ?>" id="paid_<?php echo $i ?>" required>
			<?php endif;?>
<input type="hidden" value="<?php echo $post->o_total ?>" name="maxpaid_<?php echo $post->id ?>" id="maxpaid_<?php echo $i ?>" />
			</td>
			<td>
			<?php if($invoice->approved == 'no'): ?>
			<label>Pay all</label>
			<?php echo form_checkbox('set_'.$i, '', false, 'id="'.$i.'" class="setpay"')?>
			<?php endif;?>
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
				<td></td>
				<td>
		<span class="red"><?php echo '&#8358;'.number_format($invoice_total->sumtotal, 2) ?></span>
				</td>
				<td>
		<span class="paidtotal red"><span class="red"><?php echo '&#8358;'.number_format($invoice_total->paidtotal, 2) ?></span></span>
				</td>
		<td></td>
				</tr>
		</tbody>
	</table>
	<br>
	<br>
<?php if(!empty($debt_data)):?>
<section class="title">
<h4>
Amounts brought forward
</h4>
</section>
	<table cellspacing="0">
		<thead>
			<tr>
				<th>Product</th>
				<th class="collapse">Type</th>
				<th class="collapse">Volume</th>
				<th class="collapse">Edition</th>
				<th class="collapse">Unit Price</th>
				<th class="collapse">Quantity</th>
				<th class="collapse">Unsold</th>
				<th class="collapse">Discount</th>
				<th class="collapse">Amount Due</th>
				<th class="collapse">Paid</th>
				<th class="collapse">Owing</th>
				<th class="collapse"></th>
			</tr>
		</thead>
		<tbody>
			<?php $d = 0; foreach ($debt_data as $debt) : ++$d?>
				<tr>
			<td class="collapse"><?php echo $debt->short_title ?></td>
			<td class="collapse"><?php echo ($debt->type =='booking') ? 'B' : 'C' ?></td>
			<td class="collapse"><?php echo $debt->vol_no ?></td>
			<td class="collapse"><?php echo $debt->edition_no ?></td>
			<td class="collapse"><?php echo $debt->product_price ?></td>
			<td class="collapse"><?php echo ($debt->supplied - $debt->s_supplied) ?></td>
			<td class="collapse"><?php echo ($debt->returned + $debt->add_returned) ?></td>
			<td class="collapse"><?php echo $debt->discount ?></td>
			<td class="collapse"><?php echo '&#8358;'.number_format($debt->o_total, 2) ?></td>
			<td class="collapse"><?php echo '&#8358;'.number_format($debt->paid, 2) ?></td>
<td class="collapse"><?php echo '&#8358;'.number_format($debt->o_total - $debt->paid, 2) ?></td>
			<td>
			<?php if($invoice->approved == 'no'):?>
			<label>Pay</label>
<?php echo form_checkbox('pay_'.$debt->id, '', true, 'id="'.$debt->id.'" class=""')?>
<input type="hidden" value="<?php echo ($debt->o_total - $debt->paid) ?>" name="debt_<?php echo $debt->id ?>" />
		<?php endif;?>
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
				<td></td>
				<td></td>
				<td></td>
				<td><span class="red"><?php echo '&#8358;'.number_format($invoice->debt_total, 2) ?></span></td>
				<td></td>
				</tr>
		</tbody>
	</table>
	<?php endif;?>
	<?php if($invoice->approved == 'no'):?>
	<div class="table_action_buttons">
		<?php $this->load->view('admin/partials/buttons', array('buttons' => array('update', 'reload', 'approve'))) ?>

	</div>
	<?php endif;?>
	<?php echo form_close()?>
<style>
span.red{
color:red;
font-weight:bolder;
}

table { page-break-inside:auto; }
tr    { page-break-inside:avoid; page-break-after:auto; }
thead { display:table-header-group; }
tfoot { display:table-footer-group; }

@media print
{
table {page-break-after:always}
}
</style>
<script>
$(document).ready(function() {
var pay = $("input.paid");
var paytotal = $("span.paidtotal");
var total_fields = <?php echo $count_data ?>;

pay.on('keyup', function() {
  //$(this).removeData("previousValue");
  this.value = this.value.replace(/[^0-9]/g,'0');
  this.value = this.value.replace(/^[0]+/g,'0');
});


pay.bind('change click keyup', function(){
var total = 0;
pay.each(function(){
	total += +this.value;
});
total = addThousandsSeparator(total);

paytotal.html('&#8358;'+total+'.00');
});

$("#invoice").validate();

pay.bind('change keyup', function(){

if($(this).val() > parseInt($("input#maxpaid_"+$(this).attr('data-id')).val()))
{
	alert('Paid amount cannot be more than amount due.');
	$(this).val(0);
	return false;
}

});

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
	
	$('input:checkbox').on('click', function() {
		var nid = $(this).attr('id');
			if ($(':checkbox[name="set_'+nid+'"]:checked').length){
		var nvalue = $('input#maxpaid_'+nid).val();
			$('input#paid_'+nid).val(nvalue);
        }else{
			$('input#paid_'+nid).val(0);
		}
		
		var total = 0;
		pay.each(function(){
		total += +this.value;
		});
		total = addThousandsSeparator(total);
		paytotal.html('&#8358;'+total+'.00');
    });
	
	pay.on('change', function(){
		var nid = $(this).attr('data-id');
		$(':checkbox[name="set_'+nid+'"]').prop( "checked", false );
	});
	
	$('#approve').on('click', function(){
	if(confirm('Are you sure you want to approve?')) return true;else return false;
	});
	
	$('#update').on('click', function(){
	if(confirm('Are you sure you want to update?')) return true;else return false;
	});
});
</script>