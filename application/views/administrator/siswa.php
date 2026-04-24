<div class="container-fluid">
	<div class="alert alert-success" role="alert">
        <h1><i class="fas fa-list"></i> Halaman Dashboard Siswa</h1><hr>
    </div>
    <?php echo $this->session->flashdata('pesan') ?>
    <?php echo anchor('administrator/siswa/tambah_siswa','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Siswa</button>' ) ?>
    <?php echo anchor('administrator/siswa/cetak','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-print"></i> Cetak</button>' ) ?>
    
    <table class="table table-bordered table-striped table-hover">
    	<tr>
    		<th>NO</th>
    		<th>NAMA</th>
    		<th>NISN</th>
            <th>JENIS KELAMIN</th>
            <th>AGAMA</th>
            <th>PROGRAM JURUSAN</th>
            <th>ALAMAT</th>
            <th>TANGGAL LAHIR</th>
            <th>TAHUN AKADEMIK</th>
            <th>FOTO</th>
    		<th colspan="2">AKSI</th>
    	</tr>
    	<?php 
    	$no = 1;
    	foreach ($siswa as $swa) : ?>
    	<tr>
    		<td width="20px"><?php echo $no++ ?></td>
            <td><?php echo $swa->nama_siswa ?></td>
            <td><?php echo $swa->nisn ?></td>
            <td><?php echo $swa->jenis_kelamin ?></td>
            <td><?php echo $swa->agama ?></td>
            <td><?php echo $swa->nama_projur ?></td>
            <td><?php echo $swa->alamat ?></td>
            <td><?php echo format_indo(date($swa->tempat_tanggal_lahir)) ?></td>
            <td><?php echo $swa->tahun_akademik ?></td>
            <td><?php echo $swa->foto ?></td>
    		<td width="20px"><?php echo anchor('administrator/siswa/update/'.$swa->id_siswa,'<div class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></div>') ?></td>
    		<td width="20px"><?php echo anchor('administrator/siswa/delete/'.$swa->id_siswa,'<div class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></div>') ?></td>
            <td width="20px"><?php echo anchor('administrator/siswa/delete/'.$swa->id_siswa,'<div class="btn btn-sm btn-info"><i class="fa fa-eye"></i></div>') ?></td>
    	</tr>
    	<?php endforeach; ?>
    </table>
</div>