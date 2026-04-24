<div class="container-fluid">
	<h1><i class="fas fa-university"></i> Halaman Dashboard Siswa</h1><hr>

	<?php foreach ($siswa as $swa): ?>
	 <form method="post" action="<?php echo base_url('administrator/siswa/update_aksi'); ?>">
	 	<div class="form-group">
	 		<label>ID Siswa</label>
	 		<input type="hidden" name="id_siswa" value="<?php echo $swa->id_siswa ?>">
	 		<input type="text" name="id_siswa" class="form-control" value="<?php echo $swa->id_siswa ?>" readonly>
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Siswa</label>
	 		<input type="text" name="nama_siswa" class="form-control" value="<?php echo $swa->nama_siswa ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>NISN</label>
	 		<input type="text" name="nisn" class="form-control" value="<?php echo $swa->nisn ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Jenis Kelamin</label>
	 		<select name="jenis_kelamin" class="form-control">
				<option value="">--Pilih Jenis Kelamin--</option>
				<option value="L">Laki-laki</option>
				<option value="P">Perempuan</option>				
			</select>
	 	</div>
	 	<div class="form-group">
	 		<label>Agama</label>
	 		<input type="text" name="agama" class="form-control" value="<?php echo $swa->agama ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Program Jurusan</label>
	 		<select name="nama_projur" class="form-control">
	 			<option value="<?php echo $swa->nama_projur ?>"><?php echo $swa->nama_projur; ?></option>

	 			<?php foreach ($projur as $prd): ?>
	 				<option value="<?php echo $prd->nama_projur ?>"><?php echo $prd->nama_projur; ?></option>
	 			<?php endforeach; ?>	
	 		</select>
	 	</div>
	 	<div class="form-group">
	 		<label>Alamat</label>
	 		<input type="text" name="alamat" class="form-control" value="<?php echo $swa->alamat ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Tempat Tanggal Lahir</label>
	 		<input type="date" name="tempat_tanggal_lahir" class="form-control" value="<?php echo $swa->tempat_tanggal_lahir ?>">
	 	</div>
	 		<div class="form-group">
	 		<label>Tahun Akademik</label>
	 		<select name="tahun_akademik" class="form-control">
	 			<option value="<?php echo $swa->tahun_akademik ?>"><?php echo $swa->tahun_akademik; ?></option>
	 			<?php foreach ($tahun_akademik as $tak): ?>
	 				<option value="<?php echo $tak->tahun_akademik ?>"><?php echo $tak->tahun_akademik; ?></option>
	 			<?php endforeach; ?>	
	 		</select>
	 	</div>
	 	<div class="form-group">
	 		<label>Foto</label>
	 		<input type="text" name="foto" class="form-control" value="<?php echo $swa->foto ?>">
	 	</div>
	 	<button type="submit" class="btn btn-primary">Simpan</button>
	 </form>
	<?php endforeach; ?>
</div>