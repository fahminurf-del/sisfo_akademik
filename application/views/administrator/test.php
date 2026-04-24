<div class="container-fluid">
	<?php echo form_open_multipart('administrator/siswa/tambah_siswa_aksi'); ?>
		<div class="form-group">
			<label>Nama Siswa</label>
			<input type="text" name="nama_siswa" placeholder="Nama Siswa" class="form-control">
			<?php echo form_error('nama_siswa','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>NISN</label>
			<input type="text" name="nisn" placeholder="NISN" class="form-control">
			<?php echo form_error('nisn','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Siswa</label>
			<select name="jenis_kelamin" class="form-control">
				<option value="">--Jenis Kelamin--</option>
				<option value="L">L</option>
				<option value="P">P</option>				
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
			<label>Nama Program Jurusan</label>
			<select name="nama_projur" class="form-control">
				<option value="">--Pilih Prodi--</option>
					<?php foreach($projur as $prd ): ?>
				<option value="<?php echo $prd->nama_projur ?>"><?php echo $prd->nama_projur; ?></option>
					<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group">
			<label>Alamat</label>
			<input type="text" name="alamat" placeholder="Alamat" class="form-control">
			<?php echo form_error('alamat','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Tanggal Lahir</label>
			<input type="date" name="tempat_tanggal_lahir" placeholder="Tanggal Lahir" class="form-control">
			<?php echo form_error('tempat_tanggal_lahir','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Tahun Akademik</label>
			<select name="tahun_akademik" class="form-control">
				<option value="">--Pilih Tahun Akademik--</option>
					<?php foreach($tahun_akademik as $tak ): ?>
				<option value="<?php echo $tak->tahun_akademik ?>"><?php echo $tak->tahun_akademik; ?></option>
					<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group">
			<label>Upload Foto</label>
			<input type="file" name="foto" placeholder="..Pilih Foto.." class="form-control">
		</div>
		<button type="submit" class="btn btn-sm btn-primary">Simpan</button>
	<?php echo form_close(); ?>
</div>