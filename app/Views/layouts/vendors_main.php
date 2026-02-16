<!DOCTYPE html>
<html lang="en">
<!-- BEGIN HEAD -->
<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width, initial-scale=1" name="viewport" />
	<meta name="description" content="Orders Main Content -  Layout Template" />
	<meta name="author" content="Pyrgous - Orlando Torres" />

	<title><?= $this->renderSection('title') ?? 'Orders' ?></title>
	
	<!-- CSS, JS, etc -->
    <?= $this->include('view_sections/top') ?>
</head>
<!-- END HEAD -->


<body class="page-header-fixed sidemenu-closed-hidelogo page-content-white page-md page-full-width header-white white-sidebar-color logo-indigo">
    <div class="page-wrapper">
		
		<!-- PAGE HEADER -->
			<?= $this->include('view_sections/header') ?>
		<!-- END OF PAGE HEADER -->


		<!-- start page container -->
			<div class="page-container">
				<div class="page-content-wrapper"> <!-- start page-content-wrapper -->
					<div class="page-content"> <!-- start page content -->
						<div class="container"> <!-- start main container -->
							<div class="row justify-content-center"> <!-- start main row --  -->
								<?= $this->renderSection('main_menu') ?>
								<?= $this->renderSection('modal') ?>
								<?= $this->renderSection('order_form') ?>
								<?= $this->renderSection('footer_menu') ?>
								<?= $this->renderSection('content') ?>
								<?= $this->renderSection('products_in_order') ?>
								<?= $this->renderSection('resources') ?>
								<?= $this->renderSection('activity') ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		<!-- end of page container -->
		

		<!-- PAGE FOOTER -->
			<?= $this->include('view_sections/footer') ?>	
		<!-- END OF PAGE FOOTER -->

		
		<!-- JS, etc -->
			<?= $this->include('view_sections/bottom') ?>
	</div>
</body>
</html>
