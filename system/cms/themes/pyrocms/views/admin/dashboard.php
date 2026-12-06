<!-- Add an extra div to allow the elements within it to be sortable! -->
<div id="sortable">

	<!-- Dashboard Widgets -->
	{{ widgets:area slug="dashboard" }}
	
	<!-- Begin Quick Links -->
	<?php if ($theme_options->pyrocms_quick_links == 'yes') : ?>
	<div class="one_full">
		
		<section class="draggable title">
			<h4><?php echo lang('cp:admin_quick_links') ?></h4>
			<a class="tooltip-s toggle" title="Toggle this element"></a>
		</section>
		
		<section id="quick_links" class="item <?php echo isset($rss_items) ?>">
			<div style="text-align:center;" class="content">
				<ul>
					<?php if((array_key_exists('supply', $this->permissions) OR $this->current_user->group == 'admin') AND module_enabled('supply')): ?>
					<li>
						<a class="tooltip-s" title="Manage Supplies" href="<?php echo site_url('admin/supply') ?>"><?php echo Asset::img('icons/files.png', 'Manage Bookings') ?></a>
					</li>
					<?php endif ?>
					
					<?php if((array_key_exists('product', $this->permissions) OR $this->current_user->group == 'admin') AND module_enabled('product')): ?>
					<li>
						<a class="tooltip-s" title="Manage Products" href="<?php echo site_url('admin/product') ?>"><?php echo Asset::img('icons/pages.png', 'Manage Products') ?></a>
					</li>
					<?php endif ?>
					
					<?php if((array_key_exists('agent', $this->permissions) OR $this->current_user->group == 'admin') AND module_enabled('agent')):?>
					<li>
						<a class="tooltip-s" title="Manage Agents" href="<?php echo site_url('admin/agent') ?>"><?php echo Asset::img('icons/users.png', 'Manage Agents') ?></a>
					</li>
					<?php endif ?>
				</ul>
			</div>
		</section>

	</div>	
	<?php endif ?>
	<!-- End Quick Links -->

	
	<script type="text/javascript">
		(function ($) {

			$('#remove_installer_directory').on('click', function (e) {
				e.preventDefault();
				var $parent = $(this).parent();
				$.get(SITE_URL + 'admin/remove_installer_directory', function (data) {
					$parent.removeClass('warning').addClass(data.status).html(data.message);
				});
			});
		})(jQuery);
	</script>
</div>
<!-- End sortable div -->