<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<img class="img-profile" src="<?php echo base_url () ?>assets/img/SMKNegeri_2.png">
</head>
<body>
	<p style="text-align:center;"><b>TRANSKRIP NILAI SISWA</b></p>
	<p style="text-align:center;"><b>SMKN 2 MALANG</b></p>
	<p style="text-align:center;"><b>TAHUN AKADEMIK 2023/2024</b></p>
<table border="1" style="margin-left: 9%;">
	<tr>
		<th>NO.</th>
		<th>NAMA</th>
		<th>MATA PELAJARAN</th>
		<th>KELAS</th>
		<th>PROGRAM JURUSAN</th>
		<th>NILAI</th>	
	</tr>
	<?php
	$no= 1;
	foreach ($nilai as $nli): ?>
		<tr style="text-align:center">
			<td><?php echo $no++ ?></td>
			<td><?php echo $nli->nama_siswa ?></td>
			<td><?php echo $nli->nama_matkul ?></td>
			<td><?php echo $nli->nama_kelas ?></td>
			<td><?php echo $nli->nama_projur ?></td>
			<td><?php echo $nli->total ?></td>
		</tr>
	<?php endforeach; ?>
</table>
	<script type="text/javascript">
		window.print();
	</script>
</body>
</html>