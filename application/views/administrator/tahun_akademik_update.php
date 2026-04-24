<div class="container-fluid">
	<h1><i class="fas fa-university"></i> Halaman Dashboard Tahun Akademik</h1><hr>

	<?php foreach ($tahun_akademik as $tak): ?>
	 <form method="post" action="<?php echo base_url('administrator/tahun_kademik/update_aksi'); ?>">
	 	<div class="form-group">
	 		<label>ID Tahun Akademik</label>
	 		<input type="hidden" name="id_tahun_akademik" value="<?php echo $tak->id_tahun_akademik ?>">
	 		<input type="text" name="id_tahun_akademik" class="form-control" value="<?php echo $tak->id_tahun_akademik ?>" readonly>
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Tahun Akademik</label>
	 		<input type="text" name="tahun_akademik" class="form-control" value="<?php echo $tak->tahun_akademik ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Semester Akademik</label>
	 		<select name="jenis_tahun_akademik" class="form-control">
	 			<option value="Ganjil">Ganjil</option>
	 			<option value="Genap">Genap</option>
	 		</select>
	 	</div>
	 	<button type="submit" class="btn btn-primary">Simpan</button>
	 </form>
	<?php endforeach; ?>
</div>