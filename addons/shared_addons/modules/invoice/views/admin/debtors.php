<div class="one_full">
	<section class="title">
		<h4>List of Debtors</h4>
	</section>

	<section class="item">
		<div class="content">
			<?php if ($debtors) : ?>
				<?php echo $this->load->view('admin/partials/debtors_filters') ?>
	
				<?php echo form_open('admin/invoice/print_debt_receipt') ?>
					<div id="filter-stage">
						<?php echo $this->load->view('admin/tables/debtors') ?>
					</div>
				<?php echo form_close() ?>
			<?php else : ?>
				<div class="no_data"><?php echo 'Search returned no result' ?></div>
			<?php endif ?>
		</div>
	</section>
</div>
