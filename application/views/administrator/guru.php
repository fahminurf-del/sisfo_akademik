<div class="container-fluid">
	<div class="alert alert-success" role="alert">
        <h1><i class="fas fa-chalkboard-teacher"></i> Halaman Dashboard Guru</h1><hr>
    </div>
    <?php echo $this->session->flashdata('pesan') ?>
    <?php echo anchor('administrator/guru/input','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Guru</button>' ) ?>
    <?php echo anchor('administrator/guru/print_guru','<button class="btn btn-sm btn-primary mb-3"><i class="fa fa-print"></i> Cetak</button>' ) ?>
    <table class="table table-bordered table-striped table-hover">
    	<tr>
    		<th>NO</th>
    		<th>KODE GURU</th>
    		<th>NAMA GURU</th>
            <th>TANGGAL LAHIR</th>
            <th>ALAMAT</th>
            <th>NO.HP</th>
            <th>JENIS KELAMIN</th>
            <th>AGAMA</th>
            <th>NIP</th>
            <th>FOTO</th>
    		<th colspan="2">AKSI</th>
    	</tr>
    	<?php 
    	$no = 1;
    	foreach ($guru as $dsn) : ?>
    	<tr>
    		<td width="20px"><?php echo $no++ ?></td>
    		<td><?php echo $dsn->kode_guru ?></td>
    		<td><?php echo $dsn->nama_guru ?></td>
            <td><?php echo format_indo(date($dsn->tgl_lahir)) ?></td>
            <td><?php echo $dsn->alamat ?></td>
            <td><?php echo $dsn->no_hp ?></td>
            <td><?php echo $dsn->jenis_kelamin ?></td>
            <td><?php echo $dsn->agama ?></td>
            <td><?php echo $dsn->nip ?></td>
            <td><?php echo $dsn->foto ?></td>
    		<td width="20px"><?php echo anchor('administrator/guru/update/'.$dsn->id_guru,'<div class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></div>')?></td>
    		<td width="20px"><?php echo anchor('administrator/guru/delete/'.$dsn->id_guru,'<div class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></div>')?></td>
    	</tr>
    	<?php endforeach; ?>
    </table>
</div>