<?php
$id = $_GET['id'];
    if (isset($_POST['nama_produk'])) {
        $nama_produk = $_POST['nama_produk'];
        $harga_produk = $_POST['harga_produk'];
        $stok_produk = $_POST['stok_produk'];

        $query = mysqli_query($koneksi, "UPDATE tb_produk set nama_produk='$nama_produk', harga_produk='$harga_produk', stok_produk='$stok_produk' WHERE id=$id");

        if ($query) {
            echo "<script>alert('Data berhasil diubah'); location.href='?page=produk'</script>";
        } else {
            echo "<script>alert('Data gagal diubah')</script>";
        }
    }
    //mengambil data produk yang akan diubah
    $query = mysqli_query($koneksi, "SELECT*FROM tb_produk WHERE id=$id");
    $data = mysqli_fetch_array($query);
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Ubah data produk</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Ubah Data produk</li>
    </ol>
    <a href="?page=produk" class="btn btn-warning">Kembali</a>
    <hr>
    <form action="" method="post">
        <table class="table table-bordered">
            <tr>
                <td width="200">Nama produk</td>
                <td width="1">:</td>
                <td><input class="form-control" value="<?php echo $data['nama_produk'];?>" type="text" name="nama_produk"></td>
            </tr>
            <tr>
                <td>Harga</td>
                <td>:</td>
                <td><input class="form-control" name="harga_produk" value="<?php echo $data['harga_produk'];?>"></td>
            </tr>
            <tr>
                <td>Stok proudk</td>
                <td>:</td>
                <td><input class="form-control" value="<?php echo $data['stok_produk'];?>" type="text" stop="0" name="stok_produk"></td>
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