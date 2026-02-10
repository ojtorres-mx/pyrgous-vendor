<!-- ---------------------------------------------------------------------------------------- -->
    <div class="col-12 text-dark"> <!-- close_products_in_order div -->
        <div class="row justify-content-center">
            <div class="card card-box shadow w-100" style="display:none;" id="products_added_div" data-placement="top" title="Items ya incorporados.">
                <div class="card-head shadow">
                    <header id="products-in-order-header-text">Productos</header>
                    <div class="tools">
                        <a id="close_products_in_order" class="btn-color fa fa-close" href="javascript:;" data-placement="top" title="Ocultar Panel."></a>
                        <a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
                    </div>
                </div>

                <div class="card-body p-0" id="bar-parent">

                    <div class="">
                        <table class="table table-bordered table-striped table-hover table-condensed" id="selected_products_table">
                            <thead>
                                <tr>
                                    <th class="text-center"><span class="text-dark small bold" style="padding:5px;">Producto</span></th>
                                    <th class="text-center"><span class="text-dark small bold" style="padding:5px;">Cant.</span></th>
                                    <th class="text-center"><span class="text-dark small bold" style="padding:5px;">UDM.</span></th>
                                    <th class="text-center"><span class="text-dark small bold" style="padding:5px;">Precio</span></th>
                                    <th class="text-center"><span class="text-dark small bold" style="padding:5px;">Total</span></th>
                                    <th class="text-center"><span class="fa fa-trash text-danger" style="padding:5px; font-size:10px;" data-placement="top" title="Desincorporar del Pedido."></span></th>
                                </tr>
                            </thead>

                            <tbody id="tableBody"></tbody>

                        </table>

                        <div id="create_sdp_div" class="card-footer text-left p-0" style="display:block;">
                            <i id="wait_icon" class="fa fa-spinner fa-spin text-white pull-right p-2" style="display:none;"></i>
                            <span id="result_text" class="small text-left text-dark mt-3"></span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- ---------------------------------------------------------------------------------------- -->