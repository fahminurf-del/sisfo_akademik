<?php 

class Projur extends CI_Controller
{
	public function index()
	{
		$data['projur'] = $this->projur_model->tampil_data('projur')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/projur',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function input()
	{
		$data = array(
			'id_projur' 			=> set_value('id_projur'),
			'kode_projur' 			=> set_value('kode_projur'),
			'nama_projur' 			=> set_value('nama_projur'),
			'nama_jurusan' 			=> set_value('nama_jurusan'),
			'tahun_akademik'		=> set_value('tahun_akademik'),
			'jenis_tahun_akademik'	=> set_value('jenis_tahun_akademik'),
					);
			$this->load->view('templates_administrator/header');
			$this->load->view('templates_administrator/sidebar');
			$this->load->view('administrator/projur',$data);
			$this->load->view('templates_administrator/footer');
	}
	public function tambah_projur()
	{
		$data['jurusan'] 		= $this->projur_model->tampil_data('jurusan')->result();
		$data['tahun_akademik'] = $this->projur_model->tampil_data('tahun_akademik')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/projur_form',$data);
		$this->load->view('templates_administrator/footer');
	}
	
	public function tambah_projur_aksi()
	{
		$this->_rules();
		if($this->form_validation->run() == FALSE)
		{
			$this->tambah_projur();
		}else {
			$kode_projur			= $this->input->post('kode_projur');
			$nama_projur 			= $this->input->post('nama_projur');
			$nama_jurusan 			= $this->input->post('nama_jurusan');
			$tahun_akademik			= $this->input->post('tahun_akademik');
			$jenis_tahun_akademik 	= $this->input->post('jenis_tahun_akademik');
			 
			$data = array (
				'kode_projur'			=> $kode_projur,
				'nama_projur' 			=> $nama_projur,
				'nama_jurusan'			=> $nama_jurusan,
				'tahun_akademik'		=> $tahun_akademik,
				'jenis_tahun_akademik'	=> $jenis_tahun_akademik,
			);	
				$this->projur_model->insert_data($data,'projur');
				$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil ditambahkan.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
				redirect('administrator/projur');
		}

	}
	public function _rules()
	{
		$this->form_validation->set_rules('kode_projur','kode_projur','required',['required' => 'Kode Program Jurusan Wajib Diisi']);
		$this->form_validation->set_rules('nama_projur','nama_projur','required',['required' => 'Nama Program Jurusan Wajib Diisi']);
		$this->form_validation->set_rules('nama_jurusan','nama_jurusan','required',['required' => 'Nama Jurusan Wajib Diisi']);
		$this->form_validation->set_rules('tahun_akademik','tahun_akademik','required',['required' => 'Tahun Akademik Wajib Diisi']);
		$this->form_validation->set_rules('jenis_tahun_akademik','jenis_tahun_akademik','required',['required' => 'Tahun Akademik Wajib Diisi']);
	}
	public function update($id)
	{
		$where = array('id_projur' => $id);
		$data['projur'] = $this->db->query("SELECT DISTINCT projur.id_projur, projur.kode_projur,
			projur.nama_projur,	jurusan.nama_jurusan, tahun_akademik.tahun_akademik, tahun_akademik.jenis_tahun_akademik
			FROM projur
			LEFT JOIN jurusan ON projur.nama_jurusan = jurusan.nama_jurusan
			LEFT JOIN tahun_akademik ON projur.tahun_akademik = tahun_akademik.tahun_akademik
            AND
            projur.jenis_tahun_akademik = tahun_akademik.jenis_tahun_akademik
			WHERE id_projur = $id")->result();
		$data['jurusan'] 		= $this->projur_model->tampil_data('jurusan')->result();
		$data['tahun_akademik'] = $this->projur_model->tampil_data('tahun_akademik')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/projur_update',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function update_aksi()
	{
		$id 					= $this->input->post('id_projur');
		$kode_projur 			= $this->input->post('kode_projur');
		$nama_projur 			= $this->input->post('nama_projur');
		$nama_jurusan 			= $this->input->post('nama_jurusan');
		$tahun_akademik 		= $this->input->post('tahun_akademik');
		$jenis_tahun_akademik 	= $this->input->post('jenis_tahun_akademik');

		$data = array (
			'kode_projur' 	 		=> $kode_projur,
			'nama_projur' 	 		=> $nama_projur,
			'nama_jurusan' 	 		=> $nama_jurusan,
			'tahun_akademik' 		=> $tahun_akademik,
			'jenis_tahun_akademik' 	=> $jenis_tahun_akademik
		);
		$where = array(
			'id_projur' 		=> $id
		);
		$this->projur_model->update_data($where,$data,'projur');
		$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil diperbarui.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/projur');
	}
	public function delete($id)
	{
		$where = array('id_projur' => $id);
		$this->projur_model->hapus_data($where,'projur');
		$this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">Data berhasil dihapus.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/projur');
	}
}
?>