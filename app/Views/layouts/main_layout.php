<!-- app/Views/layout/main_layout.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My CodeIgniter App</title>
    
    <!-- Include your CSS files here -->
    <script src="<?= base_url('assets/plugins/jquery-blockui/jquery.blockui.min.js') ?>"></script>
	

    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <script src="<?= base_url('public/js/custom.js') ?>"></script>
    <!--bootstrap -->
	<link href="<?= base_url('assets/plugins/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css" />
    
</head>
<body>
    <header>
        <h1>Welcome to My App</h1>
    </header>

    <div class="container">
        <!-- Include the sidebar partial here -->
        <?= view('App\Views\partials\sidebar') ?>

        <main>
            <!-- This is where the specific page content will be injected -->
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <footer>
        <p>Copyright 2025</p>
    </footer>
</body>
</html>
