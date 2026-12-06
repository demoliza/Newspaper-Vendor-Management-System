<html>
<body>
<h4>Name:<?php echo $agent->name;?></h4>
<table cellspacing="0">
		<thead>
			<tr>
				<th>Product</th>
				<th>Vol.</th>
				<th>Ed.</th>
				<th>Amount</th>
			</tr>
		</thead>
		<tbody>
		<tr>
			<td><?php echo $this->product_m->get($supply->prod_id)->short_title ?></td>
			<td><?php echo $supply->volume ?></td>
			<td><?php echo $supply->edition ?></td>
			<td><?php echo '&#8358;'.number_format($supply->paid, 2) ?></td>
		</tr>
		</tbody>	
</table>
</body>
</html>