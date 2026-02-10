<!-- ---------------------------------------------------------------------------------------- -->
    <div class="col-12 text-dark">
        <div class="row justify-content-center">
            <div class="card card-box shadow w-100" style="display:none;" id="resources_div" data-placement="top" title="Recursos/Status.">
                <div class="card-head shadow">
                    <header id="resources-header-text">Recursos</header>
                    <div class="tools">
                        <a id="close_resources" class="btn-color fa fa-close" href="javascript:;" data-placement="top" title="Ocultar Panel."></a>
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
                                <a id="close_resources_products" class="btn-color fa fa-close" href="javascript:;" data-placement="top" title="Ocultar Panel."></a>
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
                                <a id="close_resources_customers" class="btn-color fa fa-close" href="javascript:;" data-placement="top" title="Ocultar Panel."></a>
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
                                <a id="close_resources_uoms" class="btn-color fa fa-close" href="javascript:;" data-placement="top" title="Ocultar Panel."></a>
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