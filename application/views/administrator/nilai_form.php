<div class="container-fluid">
	<form method="post" action="<?php echo base_url('administrator/nilai/tambah_nilai_aksi') ?>">
		<div class="form-group">
			<label>Nama Siswa</label>
			<select name="nama_siswa" class="form-control">
				<option value="">Pilih Siswa</option>
				<?php foreach ($siswa as $swa): ?>
					<option value="<?php echo $swa->nama_siswa ?>"><?php echo $swa->nama_siswa; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group">
			<label>Nama Mapel</label>
			<select name="nama_matkul" class="form-control">
				<option value="">Pilih Mapel</option>
				<?php foreach ($matkul as $mtk): ?>
					<option value="<?php echo $mtk->nama_matkul ?>"><?php echo $mtk->nama_matkul; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group">
			<label>Nama Kelas</label>
			<select name="nama_kelas" class="form-control">
				<option value="">Pilih Kelas</option>
				<?php foreach ($kelas as $kls): ?>
					<option value="<?php echo $kls->nama_kelas ?>"><?php echo $kls->nama_kelas; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group">
			<label>Nama Projur</label>
			<select name="nama_projur" class="form-control">
				<option value="">Pilih Projur</option>
				<?php foreach ($projur as $prd): ?>
					<option value="<?php echo $prd->nama_projur ?>"><?php echo $prd->nama_projur; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group">
			<label>Total</label>
			<input type="text" name="total" placeholder="Masukkan Nilai" class="form-control">
			<?php echo form_error('total','<div class="text-danger small" ml-3>') ?>
		</div>
		<button type="submit" class="btn btn-sm btn-primary">Simpan</button>
	</form>
</div>