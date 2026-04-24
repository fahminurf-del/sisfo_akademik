<div class="container-fluid">
	<h1><i class="fas fa-university"></i> Halaman Dashboard Program Kejuruan</h1><hr>

	<?php foreach ($projur as $prd): ?>
	 <form method="post" action="<?php echo base_url('administrator/projur/update_aksi'); ?>">
	 	<div class="form-group">
	 		<label>Kode Program Kejuruan</label>
	 		<input type="hidden" name="id_projur" value="<?php echo $prd->id_projur ?>">
	 		<input type="text" name="kode_projur" class="form-control" value="<?php echo $prd->kode_projur ?>" readonly>
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Program Kejuruan</label>
	 		<input type="text" name="nama_projur" class="form-control" value="<?php echo $prd->nama_projur ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Jurusan</label>
	 		<select name="nama_jurusan" class="form-control">
	 			<option value="<?php echo $prd->nama_jurusan ?>"><?php echo $prd->nama_jurusan; ?></option>
	 			<?php foreach ($jurusan as $jrs): ?>
	 				<option value="<?php echo $jrs->nama_jurusan ?>"><?php echo $jrs->nama_jurusan; ?></option>
	 			<?php endforeach; ?> 			
	 		</select>
	 	</div>
	 	<div class="form-group">
	 		<label>Tahun Akademik</label>
	 		<select name="tahun_akademik" class="form-control">
	 			<option value="<?php echo $prd->tahun_akademik ?>"><?php echo $prd->tahun_akademik; ?></option>
	 			<?php foreach ($tahun_akademik as $tak): ?>
	 			<option value="<?php echo $tak->tahun_akademik ?>"><?php echo $tak->tahun_akademik; ?></option>
	 			<?php endforeach; ?> 			
	 		</select>
	 	</div>
	 	<div class="form-group">
	 		<label>Semester Akademik</label>
	 		<select name="jenis_tahun_akademik" class="form-control">
	 			<option value="<?php echo $prd->jenis_tahun_akademik ?>"><?php echo $prd->jenis_tahun_akademik; ?></option>
	 			<?php foreach ($tahun_akademik as $tak): ?>
	 			<option value="<?php echo $tak->jenis_tahun_akademik ?>"><?php echo $tak->jenis_tahun_akademik; ?></option>
	 			<?php endforeach; ?> 			
	 		</select>
	 	</div>
	 	<button type="submit" class="btn btn-primary">Simpan</button>
	 </form>
	<?php endforeach; ?>
</div>