<div class="container-fluid">
	<i class="fas fa-university"></i> Edit Data Guru<hr>
	<?php foreach ($guru as $dsn): ?>
	 <form method="post" action="<?php echo base_url('administrator/guru/update_aksi'); ?>">
	 	<div class="form-group">
	 		<label>Kode Guru</label>
	 		<input type="hidden" name="id_guru" value="<?php echo $dsn->id_guru ?> ">
	 		<input type="text" name="kode_guru" class="form-control" value="<?php echo $dsn->kode_guru ?>" readonly>
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Guru</label>
	 		<input type="text" name="nama_guru" class="form-control" value="<?php echo $dsn->nama_guru ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Tanggal Lahir</label>
	 		<input type="date" name="tgl_lahir" class="form-control" value="<?php echo $dsn->tgl_lahir ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Alamat</label>
	 		<input type="text" name="alamat" class="form-control" value="<?php echo $dsn->alamat ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>No.HP</label>
	 		<input type="text" name="no_hp" class="form-control" value="<?php echo $dsn->no_hp ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Jenis Kelamin</label>
	 		<select name="jenis_kelamin" class="form-control">
				<option value="">--Pilih Jenis Kelamin--</option>
				<option value="Laki-laki">Laki-laki</option>
				<option value="Perempuan">Perempuan</option>				
			</select>
	 	</div>
	 	<div class="form-group">
	 		<label>Agama</label>
	 		<select name="agama" class="form-control">
				<option value="">--Pilih Agama--</option>
				<option value="Islam">Islam</option>
				<option value="Kristen Katholik">Kristen Katholik</option>
				<option value="Kristen Protestan">Kristen Protestan</option>
				<option value="Hindu">Hindu</option>
				<option value="Buddha">Buddha</option>
				<option value="Konghuchu">Konghuchu</option>
			</select>
	 	</div>
	 	<div class="form-group">
	 		<label>NIP</label>
	 		<input type="text" name="nip" class="form-control" value="<?php echo $dsn->nip ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Foto</label>
	 		<input type="text" name="foto" class="form-control" value="<?php echo $dsn->foto ?>">
	 	</div>
	 	<button type="submit" class="btn btn-primary">Simpan</button>
	 </form>
	<?php endforeach; ?>
</div>