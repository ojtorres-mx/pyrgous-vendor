<!-- ---------------------------------------------------------------------------------------- -->
    <div id="activity_div" class="col-12 text-dark" style="display:none;">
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
                        <span class="text-dark small bold ml-2"> Almacenados localmente:</span><span style="font-size:10px;"> (Ult. 5)</span>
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
                        <span class="text-dark small bold ml-2"> Almacenados remotamente:</span><span style="font-size:10px;"> (Ult. 10)</span>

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
