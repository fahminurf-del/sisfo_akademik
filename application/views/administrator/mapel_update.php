<div class="container-fluid">
	<h1><i class="fas fa-university"></i> Update Data Mata Pelajaran</h1><hr>

	<?php foreach ($mapel as $mtk): ?>
	 <form method="post" action="<?php echo base_url('administrator/mapel/update_aksi'); ?>">
	 	<div class="form-group">
	 		<label>ID Mapel</label>
	 		<input type="hidden" name="id_mapel" value="<?php echo $mtk->id_mapel ?>"readonly>
	 		<input type="text" name="kode_mapel" class="form-control" value="<?php echo $mtk->kode_mapel ?>"readonly>
	 	</div>
	 	<div class="form-group">
	 		<label>Kode Pelajaran</label>
	 		<input type="text" name="kode_mapel" class="form-control" value="<?php echo $mtk->kode_mapel ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Mata Pelajaran</label>
	 		<input type="text" name="nama_mapel" class="form-control" value="<?php echo $mtk->nama_mapel ?>">
	 	</div>
	 	<div class="form-group">
	 		<label>Semester</label>
	 		<select name="tahun_akademik" class="form-control">
	 			<option value="<?php echo $mtk->tahun_akademik ?>"><?php echo $mtk->tahun_akademik; ?></option>
	 			<?php foreach ($tahun_akademik as $tak): ?>
	 				<option value="<?php echo $tak->tahun_akademik ?>"><?php echo $tak->tahun_akademik; ?></option>
	 			<?php endforeach; ?> 			
	 		</select>
	 	</div>
	 	<div class="form-group">
	 		<label>Nama Projur</label>
	 		<select name="nama_projur" class="form-control">
				<option value="<?php echo $mtk->nama_projur ?>"><?php echo $mtk->nama_projur; ?></option>
					<?php foreach($projur as $prd ): ?>
				<option value="<?php echo $prd->nama_projur ?>"><?php echo $prd->nama_projur; ?></option>
					<?php endforeach; ?>
			</select>
	 	</div>
	 	<button type="submit" class="btn btn-primary">Simpan</button>
	 </form>
	<?php endforeach; ?>
</div>
