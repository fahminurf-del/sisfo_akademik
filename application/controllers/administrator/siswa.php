<?php 
class Siswa extends CI_Controller {
	public function index()
	{
		$data['siswa'] = $this->siswa_model->tampil_data('siswa')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/siswa',$data);
		$this->load->view('templates_administrator/footer');
	}

	public function detail($id)
	{
		$data['detail'] = $this->siswa_model->tampil_detail_data('siswa')->result($id);
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/siswa_detail',$data);
		$this->load->view('templates_administrator/footer');
	}
//function tambah siswa
	public function tambah_siswa()
	{
		$data['projur']			 = $this->siswa_model->tampil_data('projur')->result();
		$data['tahun_akademik']	 = $this->siswa_model->tampil_data('tahun_akademik')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/siswa_form',$data);
		$this->load->view('templates_administrator/footer');
	}
//function aksi tambah siswa
	public function tambah_siswa_aksi()
	{
		$this->_rules();

		if($this->form_validation->run() == FALSE) {
			$this->tambah_siswa();
		}else{
		
			$data = aray(
						'nama_siswa' =>$nama_siswa,
						'nisn'=> $nisn,
						'jenis_kelamin'=> $jenis_kelamin,
						'agama' => $agama,
						'nama_projur' => $nama_projur,
						'alamat' => $alamat,
						'tempat_tanggal_lahir' =>$tempat_tanggal_lahir,
						'tahun_akademik' => $tahun_akademik,
						'foto' => $foto
					);

				$this->siswa_model->insert_data($data,'siswa');
				$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil ditambahkan.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
				redirect('administrator/siswa');
			}

	
//function halaman tambah siswa tidak boleh kosong
	public function _rules()
	{
		$this->form_validation->set_rules('nama_siswa','nama_siswa','required',['required' => 'Nama Siswa Wajib Diisi']);
		$this->form_validation->set_rules('nisn','nisn','required',['required' => 'NISN Wajib Diisi']);
		$this->form_validation->set_rules('jenis_kelamin','jenis_kelamin','required',['required' => 'Jenis Kelamin Wajib Diisi']);
		$this->form_validation->set_rules('agama','agama','required',['required' => 'Agama Wajib Diisi']);
		$this->form_validation->set_rules('nama_projur','nama_projur','required',['required' => 'Nama Projur Wajib Diisi']);
		$this->form_validation->set_rules('alamat','alamat','required',['required' => 'Alamat Wajib Diisi']);
		$this->form_validation->set_rules('tempat_tanggal_lahir','tempat_tanggal_lahir','required',['required' => 'TTL Wajib Diisi']);
		$this->form_validation->set_rules('tahun_akademik','tahun_akademik','required',['required' => 'Tahun Akademik Wajib Diisi']);
		$this->form_validation->set_rules('foto','foto','required',['required' => 'foto Wajib Diisi']);
	}
//function update siswa
	public function update($id)
	{
		$where = array('id_siswa' => $id);
		$data['siswa'] = $this->db->query("SELECT DISTINCT siswa.id_siswa, siswa.nama_siswa, siswa.nisn, siswa.nisn, siswa.jenis_kelamin, siswa.agama, projur.nama_projur, siswa.alamat, siswa.tempat_tanggal_lahir, tahun_akademik.tahun_akademik, siswa.foto
			FROM siswa
			INNER JOIN projur ON siswa.nama_projur = projur.nama_projur
			INNER JOIN tahun_akademik ON siswa.tahun_akademik = tahun_akademik.tahun_akademik
			WHERE id_siswa='$id'")->result();
		$data['projur'] = $this->siswa_model->tampil_data('projur')->result();
		$data['tahun_akademik'] = $this->siswa_model->tampil_data('tahun_akademik')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/siswa_update',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function update_aksi()
//function update aksi siswa
	{
		$id						= $this->input->post('id_siswa');
		$nama_siswa 			= $this->input->post('nama_siswa');
		$nisn 					= $this->input->post('nisn');
		$jenis_kelamin 			= $this->input->post('jenis_kelamin');
		$agama 					= $this->input->post('agama');
		$nama_projur 			= $this->input->post('nama_projur');
		$alamat 				= $this->input->post('alamat');
		$tempat_tanggal_lahir 	= $this->input->post('tempat_tanggal_lahir');
		$tahun_akademik 		= $this->input->post('tahun_akademik');
		$foto 					= $this->input->post('foto');

		$data = array (
			'nama_siswa' 			=> $nama_siswa,
			'nisn' 					=> $nisn,
			'jenis_kelamin' 		=> $jenis_kelamin,
			'agama'			 		=> $agama,
			'nama_projur' 			=> $nama_projur,
			'alamat' 				=> $alamat,
			'tempat_tanggal_lahir' 	=> $tempat_tanggal_lahir,
			'tahun_akademik' 		=> $tahun_akademik,
			'foto' 					=> $foto
			
		);
		$where = array(
			'id_siswa' 		=> $id
		);
		$this->siswa_model->update_data($where,$data,'siswa');
		$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil diperbarui.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/siswa');
	}
//function hapus siswa
	public function delete($id)
	{
		$where = array('id_siswa' => $id);
		$this->siswa_model->hapus_data($where,'siswa');
		$this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">Data berhasil dihapus.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/siswa');
	}
	//function cetak halaman siswa
	public function cetak()
		{
		$data['siswa'] = $this->siswa_model->tampil_data("siswa")->result();
		$this->load->view('administrator/print_siswa',$data);
		}
}

?>