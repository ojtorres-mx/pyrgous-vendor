<div id="order_form_div" class="col-12 text-dark" style="display:none;" > <!-- main order div -->
    <div class="row justify-content-center mt-1">
        <?= helper(['form', 'auth']); ?>

        <?= form_open(url_to('vendor/orders'), ['id' => 'product_order', 'onsubmit' => 'return validateForm(event)']); ?>

        <?= csrf_field() ?>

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

        <div class="card card-box shadow ">

            <div class="card-head shadow text-dark">
                <header id="general-info-header-text">Nuevo Pedido</header>
                <div class="tools">
                    <!-- <a id="close_order" class="btn-color fa fa-close"  href="javascript:;" data-placement="top" title="Ocultar Pedido."></a> -->
                    <a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;" data-placement="top" title="Colapsar."></a>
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

                <p>
                    <label class="bold" for="delivery_date"><span class="bold">Fecha estimada de entrega: <i class="fa fa-star text-danger" style="font-size:10px;"></i> </span></label>
                    <input type="date" id="delivery_date" name="delivery_date" value="" min="<?php echo date('Y-m-d'); ?>"  max="<?php echo date('2050-12-31'); ?>" class="form-control floating-label mdl-textfield__input" placeholder="Delivery Date" required>
                </p>

                <!--
                <p><span class="bold">Fecha estimada de entrega: <i class="fa fa-star text-danger" style="font-size:10px;"></i> </span>
                    <input type="text" id="delivery_date" name="delivery_date" value="" class="form-control floating-label mdl-textfield__input" placeholder="Delivery Date" required>
                </p>
                -->

                <div>
                    <p><span class="bold">Seleccione Cliente.</span>
                        <i class="fa fa-star text-danger" style="font-size:10px;"></i>
                        <select disabled onchange="customer_selected(this)" id="customers" name="customers" value="" class="form-control text-dark w-100 small" required>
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
                        <select disabled onchange="product_selected(event)" id="products" name="products" value="" class="form-control text-dark w-100 small" required>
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
                        <input disabled style="display: inline-block;" id="qty" name="qty" class="form-control  center text-dark" type="number" min="0" max="999999.99" step="0.01" value="0" placeholder=" Cant." required />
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
                        <select disabled style="display: inline-block;" id="uom" name="uom" value="kg" class="text-dark small p-0 w-100" style="font-size:10px;" required>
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
        <?= form_close(); ?>
    </div>
</div><!-- main order div -->