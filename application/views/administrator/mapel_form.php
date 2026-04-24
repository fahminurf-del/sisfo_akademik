<div class="container-fluid">
	<form method="post" action="<?php echo base_url('administrator/mapel/input_aksi') ?>">
		<div class="form-group">
			<label>Kode Mata Pelajaran</label>
			<input type="text" name="kode_mapel" placeholder="Kode Mapel" class="form-control">
			<?php echo form_error('kode_mapel','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Nama Mata Pelajaran</label>
			<input type="text" name="nama_mapel" placeholder="Nama Mapel" class="form-control">
			<?php echo form_error('nama_mapel','<div class="text-danger small" ml-3>') ?>
		</div>

		<div class="form-group">
			<label>Tahun Akademik</label>
			<select name="tahun_akademik" class="form-control">
				<option value="">--Pilih Semester--</option>
					<?php foreach($tahun_akademik as $tak): ?> 
				<option value="<?php echo $tak->tahun_akademik ?>"><?php echo $tak->tahun_akademik; ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="form-group">
			<label>Nama Program Kejuruan</label>
			<select name="nama_projur" class="form-control">
				<option value="">--Pilih Program Kejuruan--</option>
					<?php foreach($projur as $prd ): ?>	
				<option value="<?php echo $prd->nama_projur ?>"><?php echo $prd->nama_projur; ?></option>
					<?php endforeach; ?>
			</select>
		</div>
		<button type="submit" class="btn btn-sm btn-primary">Simpan</button>
	</form>
</div>