<?= $this->extend('layouts/main_content') ?>


<?= $this->section('title') ?>
Pedido
<?= $this->endSection() ?>


<?= $this->section('left_sidebar') ?>
<?= $this->include('view_sections/header') ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<?= $this->include('add_order_form') ?>
<?= $this->endSection() ?>