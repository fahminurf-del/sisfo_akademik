<div class="container-fluid">
	<h1><i class="fas fa-university"></i> Daftar Nilai Siswa</h1><hr>

	<?php foreach ($nilai as $nli): ?>
	 <form method="post" action="<?php echo base_url('administrator/nilai/update_aksi'); ?>">
	 	<div class="form-group">
	 		<label>ID Nilai</label>
	 		<input type="text" name="id_nilai" class="form-control" value="<?php echo $nli->id_nilai ?>" readonly>
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Siswa</label>
			<input type="text" name="nama_siswa" class="form-control" value="<?php echo $nli->nama_siswa ?>" readonly>
			</select>
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Mapel</label>
	 		<input type="text" name="nama_matkul" class="form-control" value="<?php echo $nli->nama_matkul ?>" readonly>
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Kelas</label>
	 		<input type="text" name="nama_kelas" class="form-control" value="<?php echo $nli->nama_kelas ?>" readonly>
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Program Kejuruan</label>
	 		<input type="text" name="nama_projur" class="form-control" value="<?php echo $nli->nama_projur ?>" readonly>
	 	</div>
	 	<div class="form-group">
	 		<label>Total</label>
	 		<input type="text" name="total" class="form-control" value="<?php echo $nli->total ?>">
	 	</div>
	 	<button type="submit" class="btn btn-primary">Simpan</button>
	 </form>
	<?php endforeach; ?>
</div>