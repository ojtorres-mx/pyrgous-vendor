    <?= helper(['form', 'auth']); ?>

    <?= form_open(url_to('vendor/orders'), ['id' => 'product_order', 'onsubmit' => 'return validateForm(event)']); ?>

    <?= csrf_field() ?>

    <!-- ----------------------------------------- -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="alert">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <!-- ----------------------------------------- -->

    <!-- Button to Open the Modal
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
        Open modal
    </button>
        -->
    <!-- The Modal -->
    <div class="modal" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header bg-b-blue text-white">
                    <h4 id="modal_header_title" class="modal-title">Modal Heading</h4>

                    <div id="loading_remote_orders_div" class="container text-center mt-1 mb-1" style="display:block;">
                        <i class="fa fa-spinner fa-spin text-white text-left" style="font-size:18px;"></i>
                        <span> Obteniendo los productos, por favor espere ...</span>
                    </div>

                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div id="modal-body" class="modal-body">
                    Modal body..
                </div>

                <!-- Modal footer -->
                <div class="modal-footer bg-b-blue text-white">
                    <button type="button" class="btn btn-xs btn-danger" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <?php
    $months = ['', 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    ?>

    <input type="hidden" id="hsubmit_flag" value="<?= false ?>" />
    <input type="hidden" id="huser_code" value="<?= $user_code ?>" />
    <input type="hidden" id="huser_name" value="<?= $user_name ?>" />
    <input type="hidden" id="hcustomer_code" value="customer_code" />
    <input type="hidden" id="hcustomer_name" value="customer_name" />
    <input type="hidden" id="hdelivery_date" value="" />

    <div id="wait_div" class="container text-center" style="display:none;">
        <i class="fa fa-spinner fa-spin text-danger text-center" style="font-size:35px;"></i>
    </div>

    <!-- ---------------------------------------------------------------------------------------- -->

    <div class="col-12">

        <!-- start widget -->
        <div class="state-overview">
            <div class="row">

                <!-- /.col -->
                <div id="order_main_div" class="">
                    <div class="info-box bg-b-blue">
                        <span class="info-box-icon push-bottom"><i class="material-icons">assignment</i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Pedido</span>

                            <div class="mb-0 p-0">
                                <hr class="text-white mb-1">
                            </div>
                            <div class="list-group list-group-flush left">
                                <a id="new" href="#" class="list-group-item text-white small pr-5" style="background-color:rgba(0, 0, 0, .2); " data-disabled="false" data-placement="top" title="Iniciar Pedido."><i class="fa fa-edit"></i> &nbsp Iniciar </a>
                                <a id="current" href="#" class="list-group-item text-white small pr-5" style="background-color:rgba(0, 0, 0, .2);" data-disabled="false" data-placement="top" title="Continuar con el Pedido actual."><i class="fa fa-refresh"></i> &nbsp Continuar </a>
                                <a id="productsInOrder" href="#" class="list-group-item text-white small pr-5" style="background-color:rgba(0, 0, 0, .2);" data-disabled="false" data-placement="top" title="Mostrar los productos del Pedido en proceso."><i class="fa fa-file-text"></i> &nbsp Mostrar</a>
                                <a id="activities" href="#" class="list-group-item text-white small pr-5" style="background-color:rgba(0, 0, 0, .2);" data-disabled="false" data-placement="top" title="Mostrar mis Pedidos."><i class="fa fa-cogs"></i> &nbsp Actividad</a>
                                <a id="resources" href="#" class="list-group-item text-white small pr-5" style="background-color:rgba(0, 0, 0, .2);" data-disabled="false" data-placement="top" title="Recursos localmente almacenados."><i class="fa fa-download"></i> &nbsp Recursos</a>
                                <a id="send" href="#" class="list-group-item text-white small pr-5" style="background-color:rgba(0, 0, 0, .2);" data-disabled="false" data-placement="top" title="Enviar el Pedido."><i class="fa fa-external-link"></i> &nbsp Enviar <i id="up-or-down" class="fa fa-thumbs-up" style="display:none;" ></i></a>
                            </div>

                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <!-- /.col -->

            </div>
        </div>
        <!-- end widget -->


        <div class="col-12"> <!-- main order div -->
            <div class="row">
                <div class="card card-box shadow" style="display:none;" id="new_order_div">

                    <div class="card-head  shadow">
                        <header id="general-info-header-text">Inf. General del Pedido</header>
                        <div class="tools">
                            <a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
                        </div>
                    </div>

                    <div class="card-body" id="bar-parent">

                        <div id="loadingIndicator" class="center" style="display: none; font-size: 40px;">
                            <p>Enviando Pedido, Por favor espere ...</p>
                            <i id="loadingIcon" class="fa fa-refresh text-primary fa-spin"></i>
                        </div>


                        <p><span class="bold">Status:</span> <span id="order_status" class="ml-1"></span></p>

                        <p><span class="bold">Requisitor:</span><span id="created_by" class="ml-1"></span></p>

                        <p><span class="bold">Solicitud: </span><span id="order_date" class="ml-1"></span></p>

                        <p><span class="bold">Fecha estimada de entrega: <i class="fa fa-star text-danger" style="font-size:10px;"></i> </span>
                            <input type="text" id="delivery_date" name="delivery_date" value="" class="form-control floating-label mdl-textfield__input" placeholder="Delivery Date" required>
                        </p>

                        <div>
                            <p><span class="bold">Seleccione Cliente.</span>
                                <i class="fa fa-star text-danger" style="font-size:10px;"></i>
                                <select onchange="customer_selected(this)" id="customers" name="customers" value="" class="form-control text-dark w-100 small" required>
                                    <option value="">Seleccione..</option>
                                    <?php foreach ($customers as $c): ?>
                                        <option value="<?php echo $c->code ?>"><?php echo $c->code . ' - ' . $c->name . '/' . $c->location ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </p>
                        </div>

                        <div class="mt-3" data-placement="top" title="Seleccione el producto y luego indique que cantidad y medida.">
                            <p>
                                <span class="bold">Seleccione Productos.</span>
                                <i id="product_star" class="fa fa-star text-danger" style="font-size:10px;"></i>
                                <select onchange="product_selected(event)" id="products" name="products" value="" class="form-control text-dark w-100 small" required>
                                    <option value="">Seleccione..</option>
                                    <?php foreach ($products as $p): ?>
                                        <option value="<?php echo $p->id ?>" data-stock="<?php echo $p->stock ?>" data-price="<?php echo $p->price ?>"><?php echo $p->name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </p>
                        </div>

                        <div class="row" data-placement="top" title="Indique la Cantidad del Producto Seleccionado.">
                            <div class="col-5">
                                <p>
                                    <span class="bold">Cantidad: </span>
                                    <i id="qty_star" class="fa fa-star text-danger" style="font-size:10px;"></i>
                                </p>
                            </div>
                            <div class="col-7">
                                <input disbled style="display: inline-block;" id="qty" name="qty" class="form-control  center text-dark" type="number" min="0" max="999999.99" step="0.01" value="0" placeholder=" Cant." required />
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-5">
                                <p>
                                    <span class="bold">Medida: </span>
                                    <i id="uom_star" class="fa fa-star text-danger" style="font-size:10px;"></i>
                                </p>
                            </div>
                            <div class="col-7" data-placement="top" title="Unidad de medida del producto selecionado, kgs, mts, lts, cm, etc">
                                <select disabled style="display: inline-block;" id="uom" name="uom" value="" class="text-dark p-1 w-100" style="font-size:10px;" required>
                                    <option value="">U.D.M.</option>
                                    <?php foreach ($uoms as $uom): ?>
                                        <option value="<?php echo $uom->code ?>"><?php echo $uom->name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <span id="result_text" class="small sbold mt-1"></span>
                        </div>

                        <div class="row mt-1" style="border-top: 3px solid #007bff; padding-top:10px;">
                            
                            <button id="update_order_btn" type="submit" class="col-4 btn btn-primary btn-sm ml-3">Incluir</button>
                            
                            <div class="col-4"></div>

                            <div class="col-4">
                                <i class="fa fa-star text-danger" style="font-size:10px;"><span class="text-dark font-bold ml-2" style="font-size:12px;">Requeridos...</span></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div><!-- main order div -->
    </div>


    <!-- ---------------------------------------------------------------------------------------- -->
    <div class="col-12">
        <div class="row justify-content-center">
            <div class="card card-box shadow w-100" style="display:none;" id="products_added_div" data-placement="top" title="Items ya incorporados.">
                <div class="card-head shadow">
                    <header id="products-in-order-header-text">Productos</header>
                    <div class="tools">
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


    <!-- ---------------------------------------------------------------------------------------- -->
    <div class="col-12">
        <div class="row justify-content-center">
            <div class="card card-box shadow w-100" style="display:none;" id="resources_div" data-placement="top" title="Recursos/Status.">
                <div class="card-head shadow">
                    <header id="products-in-order-header-text">Recursos</header>
                    <div class="tools">
                        <a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
                    </div>
                </div>

                <div class="card-body p-0 shadow" id="bar-parent">

                    <div class="">
                        <table class="table table-bordered table-striped table-hover table-condensed" id="resources_table">
                            <thead>
                                <tr>
                                    <th class="text-center"><span class="text-dark small bold" style="padding:5px;">Recurso</span></th>
                                    <th class="text-center"><span class="fa fa-download text-success" style="padding:5px; font-size:18px;" data-placement="top" title="Descargar."></span></th>
                                    <th class="text-center"><span class="fa fa-trash text-danger" style="padding:5px; font-size:18px;" data-placement="top" title="Eliminar."></span></th>
                                    <th class="text-center"><span class="fa fa-tachometer text-purple" style="padding:5px; font-size:18px;" data-placement="top" title="Tamaño."></span></th>
                                    <th class="text-center"><span class="fa fa-file-text-o text-primary" style="padding:5px; font-size:18px;" data-placement="top" title="Mostrar."></span></th>

                                </tr>
                            </thead>

                            <tbody id="resourcesTableBody">
                                <tr>
                                    <td class="text-center"><span id="resource_products_title" class="small" data-placement="top" title="Recurso.">Productos</span></td>
                                    <td class="text-center"><span id="resource_products_download" class="fa fa-download text-success" data-placement="top" title="Descargar Recurso."></span></td>
                                    <td class="text-center"><span id="resource_products_delete" class="fa fa-trash text-danger" data-placement="top" title="Eliminar este Recurso."></span></td>
                                    <td class="text-center"><span id="resource_products_length" class="small bold" data-placement="top" title="Tamaño del Recurso."></span></td>
                                    <td class="text-center"><span id="resource_products_show" class="fa fa-file-text-o text-primary" data-placement="top" title="Mostrar Recurso."></span></td>
                                </tr>

                                <tr>
                                    <td class="text-center"><span id="resource_customers_title" class="small" data-placement="top" title="Recurso.">Clientes</span></td>
                                    <td class="text-center"><span id="resource_customers_download" class="fa fa-download text-success" data-placement="top" title="Descargar Recurso."></span></td>
                                    <td class="text-center"><span id="resource_customers_delete" class="fa fa-trash text-danger" data-placement="top" title="Eliminar este Recurso."></span></td>
                                    <td class="text-center"><span id="resource_customers_length" class="small bold" data-placement="top" title="Tamaño del Recurso."></span></td>
                                    <td class="text-center"><span id="resource_customers_show" class="fa fa-file-text-o text-primary" data-placement="top" title="Mostrar Recurso."></span></td>
                                </tr>

                                <tr>
                                    <td class="text-center"><span id="resource_uom_title" class="small" data-placement="top" title="Unidades de Medida.">U.D.M.</span></td>
                                    <td class="text-center"><span id="resource_uom_download" class="fa fa-download text-success" data-placement="top" title="Descargar Recurso."></span></td>
                                    <td class="text-center"><span id="resource_uom_delete" class="fa fa-trash text-danger" data-placement="top" title="Eliminar este Recurso."></span></td>
                                    <td class="text-center"><span id="resource_uom_length" class="small bold" data-placement="top" title="Tamaño del Recurso."></span></td>
                                    <td class="text-center"><span id="resource_uom_show" class="fa fa-file-text-o text-primary" data-placement="top" title="Mostrar Recurso."></span></td>
                                </tr>

                            </tbody>

                        </table>

                        <div id="resources_card_footer_div" class="card-footer text-left p-0" style="display:block;">
                            <i id="r_wait_icon" class="fa fa-spinner fa-spin text-white pull-right p-2" style="display:none;"></i>
                            <span id="result_text" class="small text-left text-dark mt-3"></span>
                        </div>
                    </div>
                </div>

                <div id="local_products_list_div" class="col-lg-6 col-md-12 col-sm-12 col-12 p-0 m-0"  style="display:none;">
                    <div class="card card-box shadow w-100" style="display:block;" id="products_list_card">
                        <div class="card-head shadow">
                            <header>Productos</header>
                            <div class="tools">
                                <a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
                            </div>
                        </div>
                        <div class="card-body p-0 ">
                            <ul class="" id="products_data_list"></ul>
                        </div>
                    </div>
                </div>
                
                <div id="local_customers_list_div" class="col-lg-6 col-md-12 col-sm-12 col-12 p-0 m-0"  style="display:none;">
                    <div class="card card-box shadow w-100" style="display:block;" id="customers_list_card">
                        <div class="card-head shadow">
                            <header>Clientes</header>
                            <div class="tools">
                                <a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
                            </div>
                        </div>
                        <div class="card-body p-0 ">
                            <ul class="" id="customers_data_list"></ul>
                        </div>
                    </div>
                </div>

                
                <div id="local_uoms_list_div" class="col-lg-6 col-md-12 col-sm-12 col-12 p-0 m-0"  style="display:none;">
                    <div class="card card-box shadow w-100" style="display:block;" id="uoms_list_card">
                        <div class="card-head shadow">
                            <header>U.D.M.</header>
                            <div class="tools">
                                <a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
                            </div>
                        </div>
                        <div class="card-body p-0 ">
                            <ul class="" id="uoms_data_list"></ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- ---------------------------------------------------------------------------------------- -->




    <!-- ---------------------------------------------------------------------------------------- -->
    <div id="activity_div" class="col-12" style="display:none;">
        <div class="row justify-content-center">
            <div class="card card-box shadow w-100" style="display:inline-block;" id="activity_card_div">
                <div class="card-head shadow">
                    <header id="a-header-text">Pedidos - Actividad</header>
                    <div class="tools">
                        <a id="close_activities" class="btn-color fa fa-close" href="javascript:;" data-placement="top" title="Ocultar actividades."></a>
                        <a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;" data-placement="top" title="Colapsar."></a>
                    </div>
                </div>

                <div class="card-body p-0" id="bar-parent">

                    <div class="">
                        <span class="text-dark small bold ml-2"> Almacenados localmente:</span>
                        <table class="table table-bordered table-striped table-hover table-condensed" id="orders_in_localstorage_table">
                            <thead>
                                <tr>
                                    <th class="text-center p-1"><span class="text-dark small bold" style="padding:2px;">Pedido</span></th>
                                    <th class="text-center p-1"><span class="text-dark small bold" style="padding:2px;">Fecha</span></th>
                                    <th class="text-center p-1"><span class="text-dark small bold">Mostrar </span></th>
                                    <th class="text-center p-1"><span class="text-dark small bold">Borrar</span></th>
                                </tr>
                            </thead>

                            <tbody id="a_tableBody"></tbody>
                        </table>

                    </div>

                    <div class="">
                        <span class="text-dark small bold ml-2"> Almacenados remotamente:</span>

                        <table class="table table-bordered table-striped table-hover table-condensed" id="orders_at_server_table">
                            <thead>
                                <tr>
                                    <th class="text-center p-1"><span class="text-dark small bold" style="padding:2px;">Pedido</span></th>
                                    <th class="text-center p-1"><span class="text-dark small bold">Fecha </span></th>
                                    <th class="text-center p-1"><span class="text-dark small bold">Mostrar </span></th>
                                </tr>
                            </thead>

                            <tbody id="r_tableBody"></tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- ---------------------------------------------------------------------------------------- -->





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
    <?= form_close(); ?>

