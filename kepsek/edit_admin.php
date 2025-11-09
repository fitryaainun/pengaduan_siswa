<form action="update_admin.php" method="post">
    <div class="form-row">
        <div class="form-group col-md-12">
            <label>ID Admin</label>
            <input type="text" name="id_admin" value="<?php echo $data['id_petugas']; ?>" class="form-control" readonly>
        </div>

        <div class="form-group col-md-6">
            <label>Nama Admin</label>
            <input type="text" name="nama" value="<?php echo $data['nama_petugas']; ?>" class="form-control" required>
        </div>
        <div class="form-group col-md-6">
            <label>Username</label>
            <input type="text" name="username" value="<?php echo $data['username']; ?>" class="form-control" required>
        </div>

        <div class="form-group col-md-6">
            <label>Password</label>
            <input type="text" name="password" value="<?php echo $data['password']; ?>" class="form-control" required>
        </div>
        <div class="form-group col-md-6">
            <label>Telp</label>
            <input type="text" name="telp" value="<?php echo $data['telp']; ?>" class="form-control" required>
        </div>

        <!-- Hapus bagian level -->
    </div>

    <div class="form-group">
        <input type="submit" value="Edit Data" class="btn btn-primary">
        <input type="reset" value="Kosongkan" class="btn btn-warning">
    </div>
</form>
