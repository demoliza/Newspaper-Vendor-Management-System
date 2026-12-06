<section class="title">
<?php if ($this->method == 'add_edition'): ?>
	<h4>Add edition for <?php echo $product->product_title;?></h4>
<?php else: ?>
	<h4>Editing edition <?php echo $edition->edition_no ?> for <?php echo $product->product_title ?></h4>
<?php endif ?>
</section>

<section class="item">
<div class="content">
<?php echo form_open_multipart() ?>

	<div class="form_inputs" id="">
		<fieldset>
			<ul>
			<li>
			<label for="title">Volume No.<span>*</span></label>
			<div class="input"><?php echo form_input('vol_no', $edition->vol_no);?></div>
			</li>
			<li>
			<label for="title">Edition No.<span>*</span></label>
			<div class="input"><?php echo form_input('edition_no', $edition->edition_no);?></div>
			</li>
			
			<li>
			<label for="title">Quantity</label>
			<div class="input"><?php echo form_input('quantity', $edition->quantity);?></div>
			</li>
			
			</ul>
		</fieldset>
	</div>

<input type="hidden" name="product_id" value="<?php echo $product->id ?>" />

<div class="buttons">
	<?php $this->load->view('admin/partials/buttons', array('buttons' => array('save_exit', 'cancel'))) ?>
</div>

<?php echo form_close() ?>

</div>
</section>