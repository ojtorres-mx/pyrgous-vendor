<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?= $this->renderSection('title') ?? 'My App' ?></title>
    
    <!-- icons -->
	<link href="fonts/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css" />
	<link href="fonts/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
	<link href="fonts/material-design-icons/material-icon.css" rel="stylesheet" type="text/css" />
    
    <!-- jquery -->
	<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
    
    <!-- Include CSS files (Bootstrap recommended for easy collapsible sidebar) -->
	<link href="<?= base_url('assets/plugins/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    
</head>
<body>

    <!-- Header Partial -->
    <?= $this->include('partials/header') ?>

    <div class="wrapper">
        <!-- Sidebar Partial -->
        <?= $this->include('partials/sidebar') ?>

        <!-- Main Content Section -->
        <div id="content">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- Footer Partial -->
    <?= $this->include('partials/footer') ?>

    <!-- Include JS files -->
    <script src="<?= base_url('js/custom.js') ?>"></script>

    <!--bootstrap -->
	<link href="<?= base_url('assets/plugins/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css" />
</body>
</html>
