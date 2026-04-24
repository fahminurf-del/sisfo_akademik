<div class="container-fluid">
	<div class="alert alert-success" role="alert">
        <h1><i class="fas fa-university"></i> Halaman Dashboard Nilai Siswa</h1><hr>
    </div>
    <?php echo $this->session->flashdata('pesan') ?>
    <?php echo anchor('administrator/nilai/tambah_nilai','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Nilai</button>' ) ?>
    <?php echo anchor('administrator/nilai/cetak','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-print"></i> Cetak</button>' ) ?>
    <table class="table table-bordered table-striped table-hover">
    	<tr>
    		<th>NO</th>
    		<th>NAMA SISWA</th>
            <th>NAMA MAPEL</th>
            <th>NAMA KELAS</th>
            <th>NAMA PROJUR</th>
            <th>NILAI</th>
    		<th colspan="2">AKSI</th>
    	</tr>
    	<?php 
    	$no = 1;
    	foreach ($nilai as $nli) : ?>
    	<tr>
    		<td width="20px"><?php echo $no++ ?></td>
    		<td><?php echo $nli->nama_siswa ?></td>
            <td><?php echo $nli->nama_matkul ?></td>
            <td><?php echo $nli->nama_kelas ?></td>
            <td><?php echo $nli->nama_projur ?></td>
            <td><?php echo $nli->total ?></td>
    		<td width="20px"><?php echo anchor('administrator/nilai/update/'.$nli->id_nilai,'<div class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></div>') ?></td>
    		<td width="20px"><?php echo anchor('administrator/nilai/delete/'.$nli->id_nilai,'<div class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></div>') ?></td>
    	</tr>
    	<?php endforeach; ?>
    </table>
</div>