<?php
    if (isset($_POST['nama_produk'])) {
        $nama_produk = $_POST['nama_produk'];
        $harga_produk = $_POST['harga_produk'];
        $stok_produk = $_POST['stok_produk'];

        $query = mysqli_query($koneksi, "INSERT INTO tb_produk(nama_produk, harga_produk, stok_produk) values('$nama_produk', '$harga_produk', '$stok_produk')");

        if ($query) {
            echo "<script>alert('Data berhasil disimpan'); location.href='?page=produk'</script>";
        } else {
            echo "<script>alert('Data gagal disimpan')</script>";
        }
    }
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah produk</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tambah produk</li>
    </ol>
    <a href="?page=produk" class="btn btn-warning">Kembali</a>
    <hr>
    <form action="" method="post">
        <table class="table table-bordered">
            <tr>
                <td width="200">Nama produk</td>
                <td width="1">:</td>
                <td><input class="form-control" type="text" name="nama_produk"></td>
            </tr>
            <tr>
                <td>Harga</td>
                <td>:</td>
                <td><input class="form-control" type="number" name="harga_produk"></input></td>
            </tr>
            <tr>
                <td>Stok</td>
                <td>:</td>
                <td><input class="form-control" type="text" stop="0" name="stok_produk"></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Cancel</button>
                </td>
            </tr>
        </table>
    </form>
</div>