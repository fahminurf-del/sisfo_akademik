<div class="container-fluid">
    <div class="alert alert-success" role="alert">
        <h1><i class="fas fa-tachometer-alt"> Halaman Dashboard</h1></i><hr>
           <p>Hi, <b style="text-transform: uppercase;"><?php echo $username; ?></b></p>
            Anda telah login sebagai <b><?php echo $level; ?></b>
    </div>
    <div class="alert alert-success" role="alert">
      <h4 class="alert-heading"><b>Sistem Informasi Akademik SMK Negeri 2 Malang</b></h4>
      <p style="text-align: justify;">Sistem Informasi Akademik SMK Negeri 2 Malang merupakan sistem informasi yang dibangun menggunakan CodeIgniter v.3.2.2 dan menggunakan database MySQL. Sistem ini dibangun untuk membantu pegawai SMK Negeri 2 Malang dalam mengelola seluruh aspek akademik di SMK Negeri 2 Malang.</p>
      <hr>
      <p class="mb-0">Alamat : Jl. Veteran No.17, Ketawanggede, Kec. Lowokwaru, Kota Malang, Jawa Timur 65145</p>
    </div>
    <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#exampleModal">
  <i class="fas fa-cogs"></i> Control Panel
</button>
    <!-- Button trigger modal -->


<!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-cogs"></i> Control Panel</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">SISWA</p></a>
                    <i class="fas fa-3x fa-user-graduate"></i>
                </div>
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">TAHUN AKADEMIK</p></a>
                    <i class="fas fa-3x fa-calendar-alt"></i>
                </div>
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">KRS</p></a>
                    <i class="fas fa-3x fa-edit"></i>
                </div>
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">KHS</p></a>
                    <i class="fas fa-3x fa-file-alt"></i>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">INPUT NILAI</p></a>
                    <i class="fas fa-3x fa-sort-numeric-down"></i>
                </div>
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">CETAK TRANSKRIP</p></a>
                    <i class="fas fa-3x fa-print"></i>
                </div>
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">KATEGORI</p></a>
                    <i class="fas fa-3x fa-list-ul"></i>
                </div>
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">INFO KAMPUS</p></a>
                    <i class="fas fa-3x fa-bullhorn"></i>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">IDENTITAS</p></a>
                    <i class="fas fa-3x fa-id-card-alt"></i>
                </div>
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">TENTANG KAMPUS</p></a>
                    <i class="fas fa-3x fa-info-circle"></i>
                </div>
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">FASILITAS</p></a>
                    <i class="fas fa-3x fa-laptop"></i>
                </div>
                <div class="col-md-3 text-info text-center">
                    <a href="<?php echo base_url() ?>"><p class="nav-link small text-info">GALERI</p></a>
                    <i class="fas fa-3x fa-images"></i>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Save changes</button>
          </div>
        </div>
      </div>
    </div>
</div>