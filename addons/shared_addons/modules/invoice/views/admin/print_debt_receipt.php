<style>
table {
  border-spacing:0;
  border-collapse: collapse;
  text-align: left; 
  width: 50%;
  font: normal 10px/100% Arial, Helvetica, sans-serif; 
  background: #fff; 
  overflow: hidden; 
  border: 1px solid #006699; 
  -webkit-border-radius: 3px; 
  -moz-border-radius: 3px; 
  border-radius: 3px;
}

table td, .datagrid table th { padding: 3px 10px; }

table thead th {
background:-webkit-gradient( linear, left top, left bottom, color-stop(0.05, #006699), color-stop(1, #00557F) );
background:-moz-linear-gradient( center top, #006699 5%, #00557F 100% );
filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#006699', endColorstr='#00557F');
background-color:#006699; color:#ffffff; font-size: 12px; font-weight: bold; border-left: 1px solid #0070A8; 
} 

table thead th:first-child { border: none; }
table tbody td { color: #00496B; border-left: 1px solid #E1EEF4;font-size: 12px;font-weight: bold; }
table tbody td:first-child { border-left: none; }
table tbody tr:last-child td { border-bottom: none; }

.group_title{
	font-size:22px !important;
	font-weight:bolder;
}
.agent_area{
	font-size:14px;
}
</style>

<div class="company" id="ptn">
	<span style="font-weight:bold; display:block;">RECEIPT</span>
	<span style="font-weight:bold; display:block">ESTHER OBAZU-LAGOS OFFICE</span>
	<span style="margin-bottom:10px;display:block">Plot 3, Alhaji Adenekan Street,<br /> Okota, Isolo Lagos. <br />Tel: 4528556</span>
</div>

<div class="agent_area">
	<span style="width:10px;">Receipt No.:</span> <strong><?php echo sprintf("%05d", $debts[0]->id); ?></strong>
	<br/>
	<span style="width:80px;">Agent Name:</span> <strong><?php echo $debts[0]->name; ?></strong>
	<br/>
	<span style="width:80px;">Agent Zone:</span> <strong><?php echo $debts[0]->zone; ?></strong>
	<br/>
	<span style="width:43px; display:inline-block;">Date:</span> <strong><?php echo date('Y-m-d h:i:s a') ?></strong>
</div>
<br /><br />


<table style="width:50%;" border="0" cellspacing="5" cellpadding="5">
	<thead>
		<tr>
			<th>EDITION</th>
			<th>QTY</th>
			<th>TOTAL</th>
			<th>PREV.PAYM.</th>
			<th>BALANCE</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			$num = 0;
			$no_repeat = ''; 
			$i = 0;
			foreach ($debts as $invoice): 	
				$class = 'class = "GridItemStyle"';
				if ($num % 2) $class = 'class = "GridAlternatingItemStyle"';
		?>
				<?php
				if($i < 1)
				{
					if($no_repeat != $invoice->short_title)
					{
						echo '<tr style="font-size:22px;font-weight:bolder;" class="group_title"><td colspan="7">'.$invoice->short_title.'</td></tr>';
						$no_repeat = $invoice->short_title;
					}
				}
				else
				{
					if($no_repeat != $invoice->short_title)
					{
						echo '<tr style="font-size:22px;font-weight:bolder; class="group_title"><td colspan="8">'.$invoice->short_title.'</td></tr>';
						$no_repeat = $invoice->short_title;
					}
				}
				?>

			<tr>
			<td ><?php echo $invoice->edition_no;?></td>
            <td><?php echo $invoice->supplied - $invoice->s_supplied;?></td>			
			<td><?php echo '&#8358;'.number_format($invoice->o_total) ?></td>
			<td><?php echo '&#8358;'.number_format($invoice->paid) ?></td>	
			<td><?php echo '&#8358;'.number_format($invoice->o_total - $invoice->paid) ?></td>	
			</tr>
		<?php $num++; endforeach; ?>
		
		
			
			
	
		<tr><td colspan="7"><hr /></td></tr>
		
		<tr><td><strong><span style="color:red;">TOTAL</span></strong></td></tr>
		<tr><td><?php echo '&#8358;'.number_format($debt_total, 2) ?></td></tr>
		
		<tr><td><strong><span style="color:red;">OUTSTANDING</span></strong></td></tr>
		<tr><td><?php echo '&#8358;'.number_format($outstanding, 2) ?></td></tr>
		
	</tbody>
</table>
<div style="height: 10px"></div>
<div>
 
	<div style="float:left;text-align:center"><strong>ISSUED BY: <?php echo strtoupper($this->current_user->username);?></strong></div>
</div><br/>

<div style="margin-top:15px;" id="print">
<button name="printpage" id="btnPrint" onClick="print(); return false;">Print Receipt</button>
</div>
<?php echo form_open('admin/invoice/clear_debt');?>
<?php foreach($debts_ids as $id):?>
<input type="hidden" name="action_to[]" value="<?php echo $id?>" />
<?php endforeach; ?>
<div style="margin-top: 15px;text-align: center;" id="noprint">
	<button style="color: #333;" type="submit" class="clear btn btn-danger">Clear Debt</button>
</div>
</form>
<style>
body{
background:#fff !important;
}
#print{
	text-align:center;
}

span.red{
	color:red;
	font-weight:bolder;
}
.company{
	text-align:center;
}
.company h3{
	color:red;
}
.company p{
	color:#000;
	font-weight:bold;
}
h4{
	font-weight:bold;
}
@media print{
	#noprint{display:none;}
}

@media print {
#btnPrint {
display: none;
}
}
</style>
<script>
$('.clear').on('click', function(){
	if(confirm('Are you sure you want to clear this debt?')) return true;else return false;
});
</script>