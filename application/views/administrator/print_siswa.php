<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<img class="img-profile" src="<?php echo base_url () ?>assets/img/SMKNegeri_2.png">
</head>
<body>
	<p style="text-align:center;"><b>DATA SISWA</b></p>
	<p style="text-align:center;"><b>SMK NEGERI 2 MALANG</b></p>
	<p style="text-align:center;"><b>Jl. Veteran No.17, Ketawanggede, Kec. Lowokwaru, Kota Malang, Jawa Timur</b></p>
	<p style="text-align:center;"><b>Telp : 65145</b></p>
	<hr>
<table border="1">
	<tr>
		<th>NO.</th>
		<th>NAMA</th>
		<th>NISN</th>
		<th>JENIS KELAMIN</th>
		<th>AGAMA</th>
		<th>PROGRAM JURUSAN</th>
		<th>ALAMAT</th>
		<th>TANGGAL LAHIR</th>
		<th>TAHUN AKADEMIK</th>
	</tr>
	<?php
	$no= 1;
	foreach ($siswa as $swa): ?>
		<tr style="text-align:center">
			<td><?php echo $no++ ?></td>
			<td><?php echo $swa->nama_siswa ?></td>
			<td><?php echo $swa->nisn ?></td>
			<td><?php echo $swa->jenis_kelamin ?></td>
			<td><?php echo $swa->agama ?></td>
			<td><?php echo $swa->nama_projur ?></td>
			<td><?php echo $swa->alamat ?></td>
			<td><?php echo format_indo(date($swa->tempat_tanggal_lahir)) ?></td>
			<td><?php echo $swa->tahun_akademik ?></td>
		</tr>
	<?php endforeach; ?>
</table>
<br>
<br>
<br>
<br>
<br>
<br>
<p style="text-align:right;">Malang, 25 September 2024</p>
<br>
<br>
<br>
<br>
<br>
<p style="text-align:right;">Kepala Bagian Akademik</p>
	<script type="text/javascript">
		window.print();
	</script>
</body>
</html>