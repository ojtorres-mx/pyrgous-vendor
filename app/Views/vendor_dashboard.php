<!-- app/Views/home.php -->
<?= $this->extend('layouts/vendors_main') ?>

<?= $this->section('modal') ?>
    <?= $this->include('view_sections/order_modal') ?>
<?= $this->endSection() ?>


<?= $this->section('main_menu') ?>
    <?= $this->include('view_sections/order_main_menu') ?>
<?= $this->endSection() ?>


<?= $this->section('order_form') ?>
    <?= $this->include('view_sections/order_form') ?>
<?= $this->endSection() ?>


<?= $this->section('products_in_order') ?>
    <?= $this->include('view_sections/products_in_order') ?>
<?= $this->endSection() ?>


<?= $this->section('resources') ?>
    <?= $this->include('view_sections/resources') ?>
<?= $this->endSection() ?>


<?= $this->section('activity') ?>
    <?= $this->include('view_sections/activity') ?>
<?= $this->endSection() ?>


<?= $this->section('footer_menu') ?>
    <?= $this->include('view_sections/footer_menu') ?>
<?= $this->endSection() ?>





