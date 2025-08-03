<!DOCTYPE html>
<html lang="en">
    
<!-- Mirrored from coderthemes.com/ubold/layouts/default/ecommerce-products.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 10 Sep 2020 17:25:35 GMT -->
<head>
        <meta charset="utf-8" />
        <title>Tes</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
	    <link href="../assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" id="bs-default-stylesheet" />
	    <link href="../assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
	    <link href="../assets/css/bootstrap-dark.min.css" rel="stylesheet" type="text/css" id="bs-dark-stylesheet" />
	    <link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link rel="../icon" type="image/png" href="favicon.ico" /> 
    </head>

    <body class="loading">
        <div id="wrapper">
            <div class="navbar-custom">
                <div class="container-fluid">              
                    @include('admin.layout.navbar')
                    <div class="logo-box">
                        <a href="index.html" class="logo logo-light text-center">
                            <span class="logo-sm">
                                <img src="../assets/images/logo-sm.png" alt="" height="22">
                            </span>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
            <div class="left-side-menu">
                <div class="h-100" data-simplebar>
                @include('admin.layout.sidebar')
                    <div class="clearfix"></div>
                </div>
            </div>
            <div class="content-page">
                <div class="content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <div class="page-title-right">
                                    </div>
                                    <h4 class="page-title">Dashboard</h4>
                                </div>
                            </div>
                        </div>     
                        <div class="row">
                            <div class="col-12">
                                <div class="card-box">
                                    <div class="row">
                                    </div> <!-- end row -->
                                </div> <!-- end card-box -->
                            </div> <!-- end col-->
                        </div>
                        <!-- end row-->
                        <footer class="footer">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-6">
                                       <script>document.write(new Date().getFullYear())</script> &copy; Test
                                    </div>
                                </div>
                            </div>
                        </footer>
                        <!-- end Footer -->
                    </div>
                </div>
                <div class="rightbar-overlay"></div>
                <script src="../assets/js/vendor.min.js"></script>
                <script src="../assets/js/app.min.js"></script>        
            </body>
        </html>