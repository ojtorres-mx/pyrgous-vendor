<!-- start sidebar menu -->
<?php
$user = auth()->user();
$lastLoginDate = '';
if ($user) {
    $lastLoginTime = $user->lastLogin();

    if ($lastLoginTime) $lastLoginDate = $lastLoginTime->date->format('d-m-y H:i');
}
?>

<div class="sidebar-container">
    <div class="sidemenu-container navbar-collapse collapse fixed-menu">
        <div id="remove-scroll" class="left-sidemenu">
            <ul class="sidemenu  page-header-fixed slimscroll-style" data-keep-expanded="false"
                data-auto-scroll="true" data-slide-speed="200" style="padding-top: 20px">
                <li class="sidebar-toggler-wrapper hide">
                    <div class="sidebar-toggler">
                        <span></span>
                    </div>
                </li>
                <li class="sidebar-user-panel">
                    <div class="user-panel">
                        <div class="pull-left image">
                            <img src="<?= base_url('assets/img/olly-schroeder') ?>" class="img-circle user-img-circle"
                                alt="User Image" />
                        </div>
                        <div class="pull-left info p-0">
                            <a href="#">
                                <i class="fa fa-circle  <?= auth()->loggedIn() ? 'text-success' : 'text-danger'    ?>"> </i>
                                <span class="txtOnline  <?= auth()->loggedIn() ? 'text-info' : 'text-danger'    ?>"><?= auth()->loggedIn() ? 'Logged In '    : 'Please log in.' ?></span>
                            </a>
                            <a href="<?= base_url('users/new') ?>" class="btn btn-info btn-xs p-1 w-100" data-placement="top" title="Usuario Actual"><?= auth()->loggedIn() ? auth()->user()->username : '' ?></a>
                            <p class="txtOnline text-primary" data-placement="top" title="Ultimo ingreso."> <?= $lastLoginDate ?></p>
                        </div>
                    </div>
                </li>
                <li class="nav-item start ">
                    <a href="admin" class="nav-link nav-toggle">
                        <i class="fa fa-dashboard text-info"></i>
                        <span class="title">Dashboard</span>
                    </a>
                </li>


                <li class="nav-item">
                    <a href="<?= base_url('admin/products') ?>" class="nav-link nav-toggle"> <i class="fa fa-cubes text-success"></i>
                        <span class="title">Productos</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link nav-toggle"> <i class="fa fa-list text-secondary"></i>
                        <span class="title">Pedidos</span> <span class="arrow"></span>
                        <span class="label label-rouded label-menu label-success" data-placement="top" title="En Construcciòn ..">TBD</span>
                    </a>
                    <ul class="sub-menu">
                        <li class="nav-item">
                            <a href="#" class="nav-link "> <i class="material-icons text-success">list</i><span class="title"> Mostrar Todos</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link "> <i class="material-icons text-warning">person_add</i><span class="title"> Crear Nuevo</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link "> <i class="fa fa-edit text-primary"></i><span class="title"> Actualizar/Modificar</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link "> <i class="material-icons text-danger">delete</i><span class="title"> Eliminar</span></a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link nav-toggle">
                        <i class="material-icons text-primary">train</i>
                        <span class="title">Despachos</span>
                        <span class="arrow"></span>
                        <span class="label label-rouded label-menu label-danger" data-placement="top" title="En Construcciòn ..">TBD</span>
                    </a>
                    <ul class="sub-menu">
                        <li class="nav-item">
                            <a href="#" class="nav-link ">
                                <span class="title">Inbox</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link ">
                                <span class="title">View Mail</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link ">
                                <span class="title">Compose Mail</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('admin/users') ?>" class="nav-link nav-toggle"> <i class="material-icons text-danger">group</i>
                        <span class="title">Usuarios</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= url_to('login') ?>"> <i class="fa fa-arrow-right text-success"></i>
                        <span class="title">Login</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('logout') ?>" class="nav-link nav-toggle"> <i class="fa fa-arrow-left text-danger"></i>
                        <span class="title">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- end sidebar menu -->