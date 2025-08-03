<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from coderthemes.com/ubold/layouts/default/ecommerce-products.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 10 Sep 2020 17:25:35 GMT -->

<head>
    <meta charset="utf-8" />
    <title>Test</title>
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

            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <div class="page-title-right">
                            </div>
                            <h4 class="page-title">Produk</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                                    <div>
                                        <form method="GET" action="{{ route('produk.index') }}"
                                            class="d-flex align-items-center gap-1">
                                            <input type="text" name="search" class="form-control"
                                                placeholder="Cari Produk..." value="{{ request('search') }}" />
                                            <button type="submit" class="btn btn-outline-secondary"><i
                                                    class="mdi mdi-magnify"></i></button>
                                        </form>
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#filterModal">
                                            <i class="mdi mdi-filter-outline"></i> Filter
                                        </button>

                                    </div>
                                    <div>
                                        {{-- <a href="{{ route('produk_Add') }}" class="btn btn-danger waves-effect waves-light"><i class="mdi mdi-plus-circle mr-1"></i> Add New</a> --}}
                                        <form action="{{ route('produk.sync') }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success waves-effect waves-light">
                                                <i class="mdi mdi-sync mr-1"></i> Sinkronisasi Produk
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive" style="overflow-x: auto;">
                                    <table class="table dt-responsive nowrap w-100 mt-4">
                                        <thead>
                                            <tr>
                                                <th>Nama Produk</th>
                                                <th>Harga</th>
                                                <th>Deskripsi</th>
                                                <th>Kategori</th>
                                                <th>Gambar</th>
                                                {{-- <th>Aksi</th> --}}
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach ($data as $item)
                                                <tr>
                                                    {{-- <td>{{$item['users']['name']}}</td> --}}
                                                    {{-- <td>{{ $item->user->name }}</td> --}}
                                                    <td>{{ $item->title }}</td>
                                                    <td>{{ $item->price }}</td>
                                                    <td>{{ $item->description }}</td>
                                                    <td>{{ $item->category }}</td>


                                                    <td>
                                                        @if ($item->image)
                                                            <img src="{{ $item->image }}" alt=""
                                                                style="max-width: 50px; max-height: 50px;">
                                                        @else
                                                            <span>Gambar Tidak Tersedia</span>
                                                        @endif
                                                    </td>
                                                    {{-- <td>
                                                        <div class="btn-group" style="display: flex;gap: 5px;">
                                                            <a href="{{ route('produk_Edit', $item->id) }}"
                                                                class="btn btn-primary btn-sm">
                                                                <i class="bx bx-edit-alt"></i> Edit
                                                            </a>
                                                            <form action="{{ route('produk_Destroy', $item->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Yakin Ingin Menghapus?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm">
                                                                    <i class="bx bx-trash"></i> Delete
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td> --}}
                                                </tr>

                                        </tbody>
                                        @endforeach
                                    </table>
                                    <div class="d-flex justify-content-center mt-3 ">
                                        {{ $data->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                                <script>
                                    document.write(new Date().getFullYear())
                                </script> &copy; Test
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
            <!-- Modal Filter -->
            <div class="modal fade" id="filterModal" tabindex="-1" role="dialog" aria-labelledby="filterModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <form method="GET" action="{{ route('produk.index') }}" class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="filterModalLabel">Filter Produk</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {{-- <div class="form-group">
                                <label>Nama Produk</label>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="form-control" placeholder="Cari Nama Produk">
                            </div> --}}
                            <div class="form-row">
                                <div class="form-group col">
                                    <label>Harga Min</label>
                                    <input type="number" name="min_price" value="{{ request('min_price') }}"
                                        class="form-control">
                                </div>
                                <div class="form-group col">
                                    <label>Harga Max</label>
                                    <input type="number" name="max_price" value="{{ request('max_price') }}"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Kategori</label>
                                <select name="category" class="form-control">
                                    <option value="">-- Semua Kategori --</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat }}"
                                            {{ request('category') == $cat ? 'selected' : '' }}>
                                            {{ ucfirst($cat) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="mdi mdi-filter"></i>
                                Terapkan
                                Filter</button>
                            <a href="{{ route('produk.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <script src="../assets/js/vendor.min.js"></script>
            <script src="../assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
            <script src="../assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
            <script src="../assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
            <script src="../assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
            <script src="../assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
            <script src="../assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
            <script src="../assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
            <script src="../assets/libs/datatables.net-buttons/js/buttons.flash.min.js"></script>
            <script src="../assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
            <script src="../assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
            <script src="../assets/libs/datatables.net-select/js/dataTables.select.min.js"></script>
            <script src="../assets/libs/pdfmake/build/pdfmake.min.js"></script>
            <script src="../assets/libs/pdfmake/build/vfs_fonts.js"></script>
            <script src="../assets/js/pages/datatables.init.js"></script>
            <script src="../assets/js/app.min.js"></script>

</body>

</html>
