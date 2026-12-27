<!DOCTYPE html>
<html lang="en">
<head>
  
  <title>Garsoon</title>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url() ?>diseño/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="<?= base_url() ?>diseño/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?= base_url() ?>diseño/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="<?= base_url() ?>diseño/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url() ?>diseño/dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?= base_url() ?>diseño/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="<?= base_url() ?>diseño/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="<?= base_url() ?>diseño/plugins/summernote/summernote-bs4.min.css">

  <script src="<?= base_url() ?>diseño/js/jquery-3.5.1.min.js"></script>

  <script src="<?= base_url() ?>diseño/js/graficas.js"></script>


  <!-- Google Font: Source Sans Pro -->
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light text-center">
    <!-- Left navbar links -->
    <ul class="navbar-nav text-center">
      <li class="nav-item">
        <a class="nav-link pb-3" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <img src="<?= base_url() ?>diseño/imagenes/Garsoon_Nav.png" width=200 class="text-center">
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="<?= base_url() ?>diseño/imagenes/Garsoon_Icon2.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Administración</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?= base_url() ?>diseño/imagenes/admin.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?= $Mail_Us ?></a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item menu-open">
            <a href="#" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Páginas
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url() ?>inicio/admin/" class="nav-link active">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Página Principal</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                Inventario
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">6</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url() ?>inicio/inventario/" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Top Navigation</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/layout/top-nav-sidebar.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Top Navigation + Sidebar</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/layout/boxed.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Boxed</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/layout/fixed-sidebar.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Fixed Sidebar</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/layout/fixed-sidebar-custom.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Fixed Sidebar <small>+ Custom Area</small></p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/layout/fixed-topnav.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Fixed Navbar</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/layout/fixed-footer.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Fixed Footer</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/layout/collapsed-sidebar.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Collapsed Sidebar</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-drumstick-bite"></i>
              <p>
                Pedidos
              </p>
            </a>
            </li>
            <li class="nav-item">
            <a href="<?= base_url() ?>inicio/reportes" class="nav-link">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>
                Reportes de Ventas
              </p>
            </a>
            </li>
            <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-user-alt"></i>
              <p>
                Usuarios
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url() ?>inicio/registroUsu" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Registrar Usuario</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= base_url() ?>inicio/modificacion" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Modificar Usuario</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="<?= base_url() ?>inicio/cierrasesion" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>
                Cerrar Sesión
              </p>
            </a>
          </li>
          
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Registro de Platillos</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Inicio</a></li>
              <li class="breadcrumb-item active">Registro de Platillos</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">

          <div class="col-md-1">

          </div>

          <div class="col-md-9">
            <!-- jquery validation -->
            <div class="card">
              <div class="card-header text-white" style="background-color: #444242">
                <h3 class="card-title">Agregar Platillo</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="quickForm">
                <div class="card-body">
                  <div class="form-group">
                    <label>Nombre del Platillo</label>
                    <input type="text" name="nombrePlatillo" id="nombrePlatillo" class="form-control">
                  </div>
                  <div class="form-group">
                    <label>Descripción</label>
                    <input type="text" name="desc" id="desc" class="form-control">
                  </div>
                  <div class="form-group">
                    <label>Precio</label>
                    <input type="number" name="precio" id="precio" class="form-control">
                  </div>
                  <div class="form-group">
                    <label>Categoría</label>
                    <input type="text" name="categoria" id="categoria" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="icono">Ícono</label><br>
                    <img width="100" src="https://firebasestorage.googleapis.com/v0/b/garsoon-18815.appspot.com/o/images%2Fplatillos%2Falitas.png?alt=media&token=55941137-f0b1-4c52-900a-e3267652369e">
                    <input type="radio" value="https://firebasestorage.googleapis.com/v0/b/garsoon-18815.appspot.com/o/images%2Fplatillos%2Falitas.png?alt=media&token=55941137-f0b1-4c52-900a-e3267652369e" name="icono[]" id="icono1">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <img width="100" src="https://firebasestorage.googleapis.com/v0/b/garsoon-18815.appspot.com/o/images%2Fplatillos%2Fboneless.png?alt=media&token=a220049e-d047-427f-b550-9728593bd6a1">
                    <input type="radio" value="https://firebasestorage.googleapis.com/v0/b/garsoon-18815.appspot.com/o/images%2Fplatillos%2Fboneless.png?alt=media&token=a220049e-d047-427f-b550-9728593bd6a1" name="icono[]" id="icono2">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <img width="100" src="https://firebasestorage.googleapis.com/v0/b/garsoon-18815.appspot.com/o/images%2Fplatillos%2Fhamburguesas.png?alt=media&token=58b8babe-efb1-46a2-b3d9-4011c1a9dfe7">
                    <input type="radio" value="https://firebasestorage.googleapis.com/v0/b/garsoon-18815.appspot.com/o/images%2Fplatillos%2Fhamburguesas.png?alt=media&token=58b8babe-efb1-46a2-b3d9-4011c1a9dfe7" name="icono[]" id="icono3">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <img width="100" src="https://firebasestorage.googleapis.com/v0/b/garsoon-18815.appspot.com/o/images%2Fplatillos%2Fsnacks.png?alt=media&token=2df5c626-7221-4dab-bcd4-b9ed6a340bcd">
                    <input type="radio" value="https://firebasestorage.googleapis.com/v0/b/garsoon-18815.appspot.com/o/images%2Fplatillos%2Fsnacks.png?alt=media&token=2df5c626-7221-4dab-bcd4-b9ed6a340bcd" name="icono[]" id="icono4">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <input type="button" <?php echo ("onclick='agregaPlatillo();'"); ?> class="form-control btn text-white" style="background-color: #A01127" value="Insertar">
                </div>
              </form>
            </div>
            <!-- /.card -->
            </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-2">

          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy;2020 <a href="https://adminlte.io">Garsoon</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.1.0-rc 
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="<?= base_url() ?>diseño/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?= base_url() ?>diseño/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?= base_url() ?>diseño/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="<?= base_url() ?>diseño/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="<?= base_url() ?>diseño/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="<?= base_url() ?>diseño/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="<?= base_url() ?>diseño/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?= base_url() ?>diseño/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="<?= base_url() ?>diseño/plugins/moment/moment.min.js"></script>
<script src="<?= base_url() ?>diseño/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?= base_url() ?>diseño/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?= base_url() ?>diseño/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?= base_url() ?>diseño/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?= base_url() ?>diseño/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?= base_url() ?>diseño/dist/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="<?= base_url() ?>diseño/dist/js/pages/dashboard.js"></script>

<script src="<?= base_url() ?>diseño/plugins/chart.js/Chart.min.js"></script>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<!-- The core Firebase JS SDK is always required and must be listed first -->
<script src="https://www.gstatic.com/firebasejs/8.3.0/firebase-app.js"></script>

<script src="https://www.gstatic.com/firebasejs/8.3.0/firebase-firestore.js"></script&gt;></script>

<script>
  // Your web app's Firebase configuration
  var firebaseConfig = {
    apiKey: "AIzaSyCHi4cD5y_hTKZ6oq2swA7-abwXcvX09hs",
    authDomain: "garsoon-18815.firebaseapp.com",
    projectId: "garsoon-18815",
    storageBucket: "garsoon-18815.appspot.com",
    messagingSenderId: "359382188034",
    appId: "1:359382188034:web:68391a91c7bbf3efbfa71b"
  };
  // Initialize Firebase
  firebase.initializeApp(firebaseConfig);

  var db = firebase.firestore();

   function agregaPlatillo(){
    var nombrePlatillo = $("#nombrePlatillo").val();
    var desc = $("#desc").val();
    var precio = $("#precio").val();
    var categoria = $("#categoria").val();
    var icono = $('#icono').val();

    db.collection("menu").add({
        nombrePlatillo: nombrePlatillo,
        desc: desc,
        precio: precio,
        categoria: categoria,
        icono: icono,
    })
    .then((documento) => {
        //alert("Se escribió el documento con el ID " + documento.id);
        //console.log("El objeto es: %o", documento);
        location.href = "<?php echo base_url()."inicio/menu"; ?>";
    })
    .catch((error) => {
        alert("Error al agregar el documento: " + error);
    });
  }

</script>

</body>
</html>