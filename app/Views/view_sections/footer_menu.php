<div id="footer_menu" class="col-12 w-100" style="display:none;">
    <div class="row justify-content-between">
        <div class="col-2 pr-0" data-placement="top" title="Mostrar Productos Seleccionados">
            <a id="showOrderTable" href="#" class="text-white small">
                <i id="productsInOrder" class="fa fa fa-file-text text-primary mt-1" style="font-size:16px;"></i>
            </a>
        </div>

        <div class="col-2 pr-0" data-placement="top" title="Continuar con el Pedido Actual">
            <a onclick="triggerLinkClick('current')" id="continueWithOrder" href="#" class="text-white small">
                <i onclick="triggerLinkClick('current')" id="continueWithOrderIcon" class="fa fa-refresh text-primary mt-1" style="font-size:18px;"></i>
            </a>
        </div>

        <div class="col-2 pr-0" data-placement="top" title="Enviar Pedido para Proceso">
            <a onclick="submitForm()" id="menu_home" href="#" class="text-white small">
                <i id="send_order" class="fa fa-external-link text-primary mt-1" style="font-size:18px;"></i>
            </a>
        </div>

        <div class="col-2 pr-0" data-placement="top" title="Menù Principal">
            <a id="menu_home" href="<?= base_url('user-dashboard') ?>" class="text-white small">
                <i id="home" class="fa fa-home text-primary mt-1" style="font-size:18px;"></i>
            </a>
        </div>
    </div>
</div>