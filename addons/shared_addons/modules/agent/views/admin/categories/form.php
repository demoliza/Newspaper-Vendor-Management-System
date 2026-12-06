<section class="title">
	<?php if ($this->controller == 'admin_categories' && $this->method === 'edit'): ?>
	<h4><?php echo sprintf(lang('cat:edit_title'), $category->title);?></h4>
	<?php else: ?>
	<h4><?php echo lang('cat:create_title');?></h4>
	<?php endif ?>
</section>

<section class="item">
<div class="content">
<?php echo form_open($this->uri->uri_string(), 'class="crud'.((isset($mode)) ? ' '.$mode : '').'" id="categories"') ?>

<div class="form_inputs">

	<ul>
		<li class="even">
			<label for="title">Zone <span>*</span></label>
			<div class="input"><?php echo  form_input('zone', $category->zone) ?></div>
			<?php echo  form_hidden('id', $category->id) ?>
		</li>
	</ul>

</div>

	<div><?php $this->load->view('admin/partials/buttons', array('buttons' => array('save', 'cancel') )) ?></div>

<?php echo form_close() ?>
</div>
</section>