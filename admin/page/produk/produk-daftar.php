<div class="container-fluid">
    <h2 class="mt-4 mb-4"><i class="fas fa-layer-group"></i> Produk</h2>
    <div class="mb-2">
        <a href="<?='dashboard.php?modul=produk&page=produk-tambah'?>" class="btn btn-primary btn-sm"><i
                class="fa fa-plus-circle"></i> Tambah Produk</a>
    </div>
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th class="text-center" width="5%">NO</th>
                <th width="5%">KODE</th>
                <th width="15%">NAMA PRODUK</th>
                <th>DESKRIPSI</th>
                <th width="10%">QTY STOK</th>
                <th width="10%">AKSI</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>001</td>
                <td>Laptop</td>
                <td>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Placeat, officiis blanditiis id,
                    recusandae aliquam incidunt, minus voluptatum aperiam nostrum officia doloribus repudiandae!
                    Cupiditate et quia vel veritatis unde, ducimus autem!</td>
                <td class="text-center">10</td>
                <td class="text-center">
                    <a href="#" title="detail" data-toggle="tooltip" data-placement="top"><i
                            class="fa fa-eye text-success"></i></a>
                    <a href="#" title="edit" data-toggle="tooltip" data-placement="top"><i
                            class="fa fa-edit text-warning"></i></a>
                    <a href="#" title="hapus" data-toggle="tooltip" data-placement="top"><i
                            class="fa fa-trash text-danger"
                            onclick="return confirm('data ini akan dihapus, apakah anda yakin? ');"></i></a>
                </td>
            </tr>
        </tbody>
    </table>

</div>
<!--END container-fluid-->