	<table cellspacing="0">
		<thead>
			<tr>
				<th class="collapse">Agent</th>
				<th class="collapse">Zone</th>
				<th class="collapse">Product</th>
				<th class="collapse">Volume</th>
				<th class="collapse">Edition</th>
				<th class="collapse">Type</th>
				<th class="collapse">Total Supplied</th>
				<th class="collapse">Total Returned</th>
				<th class="collapse">Total Sold</th>
				<th class="collapse">Total Discount</th>
				<!--<th class="collapse">Short Supply</th>-->
				<th class="collapse">Total Amt. Due </th>
				<th class="collapse">Total Paid</th>
				<th class="collapse">Balance</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($report as $post): ?>
			<?php $balance = $post->tpaid - $post->tamount?>
			<?php $tsupply = $post->tsupplied - $post->tssupplied?>
			<?php $treturned = $post->treturned + $post->taddreturned?>
				<tr>
	<td><?php echo $post->name ?></td>
	<td><?php echo $post->zone ?></td>
	<td><?php echo $post->short_title ?></td>
	<td><?php echo $post->vol_no ?></td>
	<td><?php echo $post->edition_no ?></td>
	<td><?php echo $post->type ?></td>
	<td><?php echo $tsupply ?></td>
	<td><?php echo $treturned?></td>
	<td><?php echo $tsupply - $treturned?></td>
	<td><?php echo $post->tdiscount ?></td>
	<!--<td><?php //echo $post->tssupplied ?></td>-->
	<td><?php echo '&#8358;'.number_format($post->tamount, 2) ?></td>
	<td><?php echo '&#8358;'.number_format($post->tpaid, 2) ?></td>
<td<?php echo ($balance < 0) ? ' style="color:red;"' : ' style="color:green;"'?>><?php echo '&#8358;'.number_format($balance, 2) ?></td>
			   </tr>
			<?php endforeach ?>
			<tr>
				<td><span class="red">Total:</span></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td>
				<span class="red"><?php echo $sumtotal->suppliedtotal ?></span>
				</td>
				<td>
				<span class="red"><?php echo $sumtotal->returnedtotal ?></span>
				</td>
				<td>
				<span class="red"><?php echo $sumtotal->soldtotal ?></span>
				</td>
				<td>
				<span class="red"><?php echo $sumtotal->discounttotal ?></span>
				</td>
				<!--<td></td>-->
				<td>
				<span class="red"><?php echo '&#8358;'.number_format($sumtotal->ttotal, 2) ?></span>
				</td>
				<td>
				<span class="red"><?php echo '&#8358;'.number_format($sumtotal->paidtotal, 2) ?></span>
				</td>
				<td>
				<span class="red"><?php echo '&#8358;'.number_format($sumtotal->ttotal - $sumtotal->paidtotal, 2) ?></span>
				</td>
				</tr>
		</tbody>
	</table>

	<?php $this->load->view('admin/partials/pagination') ?>
	
<style>
span.red{
color:red;
font-weight:bolder;
}
</style>