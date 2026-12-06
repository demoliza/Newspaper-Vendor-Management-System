<style>
table {
  border-spacing:0;
  border-collapse: collapse;
  text-align: left; 
  width: 100%;
  font: normal 12px/150% Arial, Helvetica, sans-serif; 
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
background-color:#006699; color:#ffffff; font-size: 15px; font-weight: bold; border-left: 1px solid #0070A8; 
} 

table thead th:first-child { border: none; }
table tbody td { color: #00496B; border-left: 1px solid #E1EEF4;font-size: 15px;font-weight: bold; }
table tbody td:first-child { border-left: none; }
table tbody tr:last-child td { border-bottom: none; }

.group_title{
	font-size:22px !important;
	font-weight:bolder;
}
.agent_area{
	font-size:17px;
}
</style>

<div class="company" id="ptn">
	<span style="font-weight:bold; display:block;">RECEIPT</span>
	<span style="font-weight:bold; display:block">ESTHER OBAZU-LAGOS OFFICE</span>
	<span style="margin-bottom:10px;display:block">Plot 3, Alhaji Adenekan Street,<br /> Okota, Isolo Lagos. <br />Tel: 4528556</span>
</div>

<div class="agent_area">
	<span style="width:10px;">Receipt No.:</span> <strong><?php echo sprintf("%05d", $invoice->id); ?></strong>
	<br/>
	<span style="width:80px;">Agent Name:</span> <strong><?php echo $invoice_data[0]->name; ?></strong>
	<br/>
	<span style="width:80px;">Agent Zone:</span> <strong><?php echo $invoice_data[0]->zone; ?></strong>
	<br/>
	<span style="width:43px; display:inline-block;">Date:</span> <strong><?php echo $invoice->created ?></strong>
</div>
<br /><br />


<table border="0" cellspacing="5" cellpadding="5">
	<thead>
		<tr>
			<th>EDITION</th>	
			<th>QTY</th>
			<th>UNS.</th>
			<th>DISC.</th>
			<th>TOTAL</th>
			<th>PAID</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			$num = 0;
			$no_repeat = ''; 
			$i = 0;
			foreach ($invoice_data as $invoice): 	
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
            <td><?php echo $invoice->returned + $invoice->add_returned;?></td>				
            <td><?php echo $invoice->discount;?></td>				
			<td><?php echo '&#8358;'.number_format($invoice->o_total) ?></td>																			
			<td><?php echo '&#8358;'.number_format($invoice->paid) ?></td>																						
			</tr>
		<?php $num++; endforeach; ?>
		
		
			
			
	
		<tr><td colspan="7"><hr /></td></tr>
		
		<tr><td><strong><span style="color:red;">BROUGHT FORWARD</span></strong></td></tr>
		<tr>
		<td><?php echo '&#8358;'.number_format($invoice_debt, 2) ?></td>
		</tr>
		
		<tr>
			<td><strong><span style="color:red;">AMOUNT DUE</span></strong></td>
		</tr>

		
		<tr>
			<td><?php echo '&#8358;'.number_format($invoice_total->sumtotal + $invoice_debt, 2) ?></td>
		</tr>
		
		<tr>
			<td><strong><span style="color:red;">AMOUNT PAID</span></strong></td>
		</tr>

	
		<tr>
			<td><?php echo '&#8358;'.number_format($invoice_total->paidtotal + $debt_total, 2) ?></td>
		</tr>
		
<tr><td><strong><span style="color:red;">OUTSTANDING </span></strong></td></tr>
		<tr>
		<td><?php echo '&#8358;'.number_format(($invoice_total->sumtotal + $invoice_debt) - ($invoice_total->paidtotal + $debt_total), 2) ?></td>
		</tr>
		<tr><td colspan="7"><hr /></td></tr>
		
		
		
	</tbody>
</table>
<div style="height: 10px"></div>
<div>
 
	<div style="float:left;text-align:center"><strong>ISSUED BY: <?php echo strtoupper($this->current_user->username);?></strong></div>
</div><br/>
<?php if($rinvoice_data->approved == 'yes'):?>
<div style="margin-top:15px;" id="print"><button name="printpage" id="btnPrint" onClick="print(); return false;">Print Receipt</button></div>
<?php endif;?>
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