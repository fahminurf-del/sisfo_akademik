<div class="container-fluid">
	<form method="post" action="<?php echo base_url('administrator/projur/tambah_projur_aksi') ?>">
		<div class="form-group">
			<label>Kode Program Kejuruan</label>
			<input type="text" name="kode_projur" placeholder="Kode Prodi" class="form-control">
			<?php echo form_error('kode_projur','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Nama Program Kejuruan</label>
			<input type="text" name="nama_projur" placeholder="Nama Prodi" class="form-control">
			<?php echo form_error('nama_projur','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Nama Jurusan</label>
			<select name="nama_jurusan" class="form-control">
				<option value="">--Pilih Jurusan--</option>
					<?php foreach($jurusan as $jrs ): ?>
				<option value="<?php echo $jrs->nama_jurusan ?>"><?php echo $jrs->nama_jurusan; ?></option>
					<?php endforeach; ?>
			</select>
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
			<label>Semester Akademik</label>
			<select name="jenis_tahun_akademik" class="form-control">
				<option value="">--Pilih Semester Akademik--</option>
					<?php foreach($tahun_akademik as $tak ): ?>
				<option value="<?php echo $tak->jenis_tahun_akademik ?>"><?php echo $tak->jenis_tahun_akademik; ?></option>
					<?php endforeach; ?>
			</select>
		</div>
		<button type="submit" class="btn btn-sm btn-primary">Simpan</button>
	</form>
</div>