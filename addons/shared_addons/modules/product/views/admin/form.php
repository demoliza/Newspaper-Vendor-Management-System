<section class="title">
<?php if ($this->method == 'create'): ?>
	<h4><?php echo lang('product:create_title') ?></h4>
<?php else: ?>
	<h4><?php echo sprintf(lang('product:edit_title'), $post->product_title) ?></h4>
<?php endif ?>
</section>

<section class="item">
<div class="content">

<?php echo form_open_multipart() ?>

<div class="tabs">

	<ul class="tab-menu">
		<?php if ($stream_fields): ?><li><a href="#product-custom-fields"><span><?php echo lang('global:custom_fields') ?></span></a></li><?php endif; ?>
	</ul>

	<?php if ($stream_fields): ?>

	<div class="form_inputs" id="product-custom-fields">
		<fieldset>
			<ul>

				<?php foreach ($stream_fields as $field) echo $this->load->view('admin/partials/streams/form_single_display', array('field' => $field), true) ?>

			</ul>
		</fieldset>
	</div>

	<?php endif; ?>

</div>

<input type="hidden" name="row_edit_id" value="<?php if ($this->method != 'create'): echo $post->id; endif; ?>" />

<div class="buttons">
	<?php $this->load->view('admin/partials/buttons', array('buttons' => array('save', 'save_exit', 'cancel'))) ?>
</div>

<?php echo form_close() ?>

</div>
</section>