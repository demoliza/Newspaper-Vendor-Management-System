<div class="one_full">
	<section class="title">
		<h4><?php echo lang('agent:posts_title') ?></h4>
	</section>

	<section class="item">
		<div class="content">
			<?php if ($agent) : ?>
				<?php echo $this->load->view('admin/partials/filters') ?>
	
				<?php echo form_open('admin/agent/action') ?>
					<div id="filter-stage">
						<?php echo $this->load->view('admin/tables/posts') ?>
					</div>
				<?php echo form_close() ?>
			<?php else : ?>
				<div class="no_data"><?php echo lang('agent:currently_no_posts') ?></div>
			<?php endif ?>
		</div>
	</section>
</div>
