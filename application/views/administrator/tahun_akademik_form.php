<div class="container-fluid">
	<form method="post" action="<?php echo base_url('administrator/tahun_akademik/tambah_tahun_akademik_aksi') ?>">
		<div class="form-group">
			<label>Nama tahun_akademik</label>
			<input type="text" name="tahun_akademik" placeholder="Nama tahun_akademik" class="form-control">
			<?php echo form_error('tahun_akademik','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Semester</label>
			<select name="jenis_tahun_akademik" class="form-control">
				<option value="">--Pilih Semester--</option>	
				<option value="Ganjil">Ganjil</option>
				<option value="Genap">Genap</option>	
			</select>
		</div>
		<button type="submit" class="btn btn-sm btn-primary">Simpan</button>
	</form>
</div>