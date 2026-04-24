<div class="container-fluid">
	<form method="post" action="<?php echo base_url('administrator/kelas/input_aksi') ?>">
		<div class="form-group">
			<label>Nama Kelas</label>
			<input type="text" name="nama_kelas" placeholder="Nama Kelas" class="form-control">
			<?php echo form_error('nama_kelas','<div class="text-danger small" ml-3>') ?>
		</div>
		<div class="form-group">
			<label>Nama Program Jurusan</label>
			<select name="nama_projur" class="form-control">
				<option value="">--Pilih Program Jurusan--</option>
					<?php foreach($projur as $prd ): ?>
				<option value="<?php echo $prd->nama_projur ?>"><?php echo $prd->nama_projur; ?></option>
					<?php endforeach; ?>
			</select>
		</div>
			<div class="form-group">
			<label>Wali Kelas</label>
			<select name="nama_guru" class="form-control">
				<option value="">--Pilih Wali Kelas--</option>
					<?php foreach($guru as $dsn ): ?>
				<option value="<?php echo $dsn->nama_guru ?>"><?php echo $dsn->nama_guru; ?></option>
					<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group">
			<label>Jumlah</label>
			<input type="number" name="jumlah" placeholder="Jumlah" class="form-control">
			<?php echo form_error('jumlah','<div class="text-danger small" ml-3>') ?>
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
		<button type="submit" class="btn btn-sm btn-primary">Simpan</button>
	</form>
</div>