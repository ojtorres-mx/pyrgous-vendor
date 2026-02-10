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

<body class="page-header-fixed sidemenu-closed-hidelogo page-content-white page-md header-white white-sidebar-color logo-indigo">

    <!-- start page-wrapper -->
    <div class="page-wrapper">

        <!-- PAGE HEADER -->
		<?= $this->include('view_sections/header') ?>
        <!-- END OF PAGE HEADER -->

        <!-- start page container -->
        <div class="page-container">
            
            <!-- START LEFT SIDEBAR -->
			<?php // $this->include('view_sections/left_sidebar') ?>
            <!-- END   LEFT SIDEBAR -->

            <!-- start page content -->
            <div class="page-content-wrapper">
                <div class="page-content">
                    <?= $this->renderSection('content') ?>
                </div>
            </div>
            <!-- end page content -->
            
        </div>
        <!-- end page container -->

    </div> 
    <!-- end page-wrapper -->


	<!-- PAGE FOOTER -->
	<?= $this->include('view_sections/footer') ?>	
	<!-- END OF PAGE FOOTER -->

	<?= $this->include('view_sections/bottom') ?>
</body>
</html>