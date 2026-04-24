<div class="container-fluid">
	<div class="alert alert-success" role="alert">
        <h1><i class="fas fa-book"></i> Halaman Dashboard Mata Pelajaran</h1><hr>
    </div>
    <?php echo $this->session->flashdata('pesan') ?>
    <?php echo anchor('administrator/mapel/tambah_mapel','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Mata Pelajaran</button>' ) ?>
    <?php echo anchor('administrator/mapel/print_mapel','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-print"></i> Cetak</button>' ) ?>
    <table class="table table-bordered table-striped table-hover">
    	<tr>
    		<th>NO</th>
    		<th>KODE MATA PELAJARAN</th>
    		<th>NAMA MATA PELAJARAN</th>
            <th>TAHUN AKADEMIK</th>
            <th>NAMA PROGRAM JURUSAN</th>
    		<th colspan="2">AKSI</th>
    	</tr>
    	<?php 
    	$no = 1;
        foreach($mapel as $mtk) :?>
    	<tr>
    		<td width="20px"><?php echo $no++ ?></td>
    		<td><?php echo $mtk->kode_mapel ?></td>
    		<td><?php echo $mtk->nama_mapel ?></td>
            <td><?php echo $mtk->tahun_akademik ?></td>
            <td><?php echo $mtk->nama_projur ?></td>
    		<td width="20px"><?php echo anchor('administrator/mapel/update/'.$mtk->id_mapel,'<div class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></div>')?></td>
    		<td width="20px"><?php echo anchor('administrator/mapel/delete/'.$mtk->id_mapel,'<div class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></div>')?></td>
    	</tr>
    	<?php endforeach; ?>
    </table>
</div>