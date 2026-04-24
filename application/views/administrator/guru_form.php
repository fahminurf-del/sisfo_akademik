<div class="container-fluid">
	<?php echo form_open_multipart('administrator/guru/input_aksi'); ?>
		<div class="form-group">
			<label>Kode Guru</label>
			<input type="text" name="kode_guru" placeholder="Kode guru" class="form-control">
			<?php echo form_error('kode_guru','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Nama Guru</label>
			<input type="text" name="nama_guru" placeholder="Nama guru" class="form-control">
			<?php echo form_error('nama_guru','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Tanggal Lahir</label>
			<input type="date" name="tgl_lahir" placeholder="Tanggal Lahir" class="form-control">
			<?php echo form_error('tgl_lahir','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Alamat</label>
			<input type="text" name="alamat" placeholder="Alamat" class="form-control">
			<?php echo form_error('alamat','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>No.HP</label>
			<input type="text" name="no_hp" placeholder="No.HP" class="form-control">
			<?php echo form_error('no_hp','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Jenis Kelamin</label>
			<select name="jenis_kelamin" class="form-control">
				<option value="">--Jenis Kelamin--</option>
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
			<input type="text" name="nip" placeholder="NIP" class="form-control">
			<?php echo form_error('nip','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Upload Foto</label>
			<input type="text" name="foto" placeholder="Foto" class="form-control">
			<?php echo form_error('foto','<div class="text-danger small" ml-3>') ?>
		</div>
		<button type="submit" class="btn btn-sm btn-primary">Simpan</button>
	<?php echo form_close(); ?>
</div>