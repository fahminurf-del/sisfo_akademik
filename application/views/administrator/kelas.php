<div class="container-fluid">
	<div class="alert alert-success" role="alert">
        <h1><i class="fas fa-university"></i> Halaman Dashboard Kelas</h1><hr>
    </div>
    <?php echo $this->session->flashdata('pesan') ?>
    <?php echo anchor('administrator/kelas/tambah_kelas','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Kelas</button>' ) ?>
    
    <table class="table table-bordered table-striped table-hover">
    	<tr>
    		<th>NO</th>
    		<th>NAMA KELAS</th>
    		<th>NAMA PROGRAM KEJURUAN</th>
            <th>WALI KELAS</th>
            <th>JUMLAH SISWA</th>
            <th>TAHUN AKADEMIK</th>
    		<th colspan="2">AKSI</th>
    	</tr>
    	<?php 
    	$no = 1;
    	foreach ($kelas as $kls) : ?>
    	<tr>
    		<td width="20px"><?php echo $no++ ?></td>
    		<td><?php echo $kls->nama_kelas ?></td>
    		<td><?php echo $kls->nama_projur ?></td>
            <td><?php echo $kls->nama_guru ?></td>
            <td><?php echo $kls->jumlah ?></td>
            <td><?php echo $kls->tahun_akademik ?></td>
    		<td width="20px"><?php echo anchor('administrator/kelas/update/'.$kls->id_kelas,'<div class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></div>') ?></td>
    		<td width="20px"><?php echo anchor('administrator/kelas/delete/'.$kls->id_kelas,'<div class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></div>') ?></td>
    	</tr>
    	<?php endforeach; ?>
    </table>
</div>