<div class="container-fluid">
	<div class="alert alert-success" role="alert">
        <h1><i class="fas fa-university"></i> Halaman Dashboard Program Kejuruan</h1><hr>
    </div>
    <?php echo $this->session->flashdata('pesan') ?>
    <?php echo anchor('administrator/projur/tambah_projur','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Projur</button>' ) ?>
    <?php echo anchor('administrator/projur/print_projur','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-print"></i> Cetak</button>' ) ?>
    <table class="table table-bordered table-striped table-hover">
    	<tr>
    		<th>NO</th>
    		<th>KODE PROGRAM KEJURUAN</th>
    		<th>NAMA PROGRAM KEJURUAN</th>
            <th>NAMA JURUSAN</th>
            <th>TAHUN AKADEMIK</th>
            <th>SEMESTER</th>
    		<th colspan="2">AKSI</th>
    	</tr>
    	<?php 
    	$no = 1;
    	foreach ($projur as $prd) : ?>
    	<tr>
    		<td width="20px"><?php echo $no++ ?></td>
    		<td><?php echo $prd->kode_projur ?></td>
    		<td><?php echo $prd->nama_projur ?></td>
            <td><?php echo $prd->nama_jurusan ?></td>
            <td><?php echo $prd->tahun_akademik ?></td>
            <td><?php echo $prd->jenis_tahun_akademik ?></td>
    		<td width="20px"><?php echo anchor('administrator/projur/update/'.$prd->id_projur,'<div class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></div>') ?></td>
    		<td width="20px"><?php echo anchor('administrator/projur/delete/'.$prd->id_projur,'<div class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></div>') ?></td>
    	</tr>
    	<?php endforeach; ?>
    </table>
</div>