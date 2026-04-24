<div class="container-fluid">
	<h1><i class="fas fa-university"></i> Halaman Dashboard Kelas</h1><hr>

	<?php foreach ($kelas as $kls): ?>
	 <form method="post" action="<?php echo base_url('administrator/kelas/update_aksi'); ?>">
	 	<div class="form-group">
	 		<label>ID Kelas</label>
	 		<input type="text" name="id_kelas" class="form-control" value="<?php echo $kls->id_kelas ?>"readonly>
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Kelas</label>
	 		<input type="text" name="nama_kelas" class="form-control" value="<?php echo $kls->nama_kelas ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Projur</label>
	 		<select name="nama_projur" class="form-control">
	 			<option value="<?php echo $kls->nama_projur ?>"><?php echo $kls->nama_projur; ?></option>
	 			<?php foreach ($projur as $prd): ?>
	 				<option value="<?php echo $prd->nama_projur ?>"><?php echo $prd->nama_projur; ?></option>
	 			<?php endforeach; ?> 			
	 		</select>
	 	</div>
	 	<div class="form-group">
	 		<label>Wali Kelas</label>
	 		<select name="nama_guru" class="form-control">
	 			<option value="<?php echo $kls->nama_guru ?>"><?php echo $kls->nama_guru; ?></option>
	 			<?php foreach ($guru as $dsn): ?>
	 				<option value="<?php echo $dsn->nama_guru ?>"><?php echo $dsn->nama_guru; ?></option>
	 			<?php endforeach; ?>	
	 		</select>
	 	</div>
	 	<div class="form-group">
	 		<label>Jumlah</label>
	 		<input type="text" name="jumlah" class="form-control" value="<?php echo $kls->jumlah ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Tahun Akademik</label>
	 		<select name="tahun_akademik" class="form-control">
	 			<option value="<?php echo $kls->tahun_akademik ?>"><?php echo $kls->tahun_akademik; ?></option>
	 			<?php foreach ($tahun_akademik as $tak): ?>
	 				<option value="<?php echo $tak->tahun_akademik ?>"><?php echo $tak->tahun_akademik; ?></option>
	 			<?php endforeach; ?> 			
	 		</select>
	 	</div>
	 	<button type="submit" class="btn btn-primary">Simpan</button>
	 </form>
	<?php endforeach; ?>
</div>