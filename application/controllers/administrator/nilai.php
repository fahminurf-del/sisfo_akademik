<?php 

class Nilai extends CI_Controller
{
	public function index()
	{
		$data['nilai'] = $this->nilai_model->tampil_data('nilai')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/nilai',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function input()
	{
		$data = array(
			'id_nilai' 		=> set_value('id_nilai'),
			'nama_siswa' 	=> set_value('nama_siswa'),
			'nama_matkul' 	=> set_value('nama_matkul'),
			'nama_kelas' 	=> set_value('nama_kelas'),
			'nama_projur' 	=> set_value('nama_projur'),
			'total' 		=> set_value('total'),
					);
			$this->load->view('templates_administrator/header');
			$this->load->view('templates_administrator/sidebar');
			$this->load->view('administrator/nilai',$data);
			$this->load->view('templates_administrator/footer');
	}
	public function tambah_nilai()
	{
		$data['siswa'] 	= $this->nilai_model->tampil_data('siswa')->result();
		$data['matkul'] = $this->nilai_model->tampil_data('matkul')->result();
		$data['kelas'] 	= $this->nilai_model->tampil_data('kelas')->result();
		$data['projur'] = $this->nilai_model->tampil_data('projur')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/nilai_form',$data);
		$this->load->view('templates_administrator/footer');
	}
	
	public function tambah_nilai_aksi()
	{
		$this->_rules();
		if($this->form_validation->run() == FALSE)
		{
			$this->tambah_nilai();
		}else {
			$nama_siswa 	= $this->input->post('nama_siswa');
			$nama_matkul 	= $this->input->post('nama_matkul');
			$nama_kelas 	= $this->input->post('nama_kelas');
			$nama_projur 	= $this->input->post('nama_projur');
			$total 			= $this->input->post('total');
			 
			$data = array (
				'nama_siswa'	=> $nama_siswa,
				'nama_matkul'	=> $nama_matkul,
				'nama_kelas'	=> $nama_kelas,
				'nama_projur'	=> $nama_projur,
				'total'			=> $total,
			);
				$this->nilai_model->insert_data($data,'nilai');
				$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil ditambahkan.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
				redirect('administrator/nilai');
		}

	}
	public function _rules()
	{
		$this->form_validation->set_rules('nama_siswa','nama_siswa','required',['required' => 'Nama ID Siswa Wajib Diisi']);
		$this->form_validation->set_rules('nama_matkul','nama_matkul','required',['required' => 'Nama ID Siswa Wajib Diisi']);
		$this->form_validation->set_rules('nama_kelas','nama_kelas','required',['required' => 'Nama ID Siswa Wajib Diisi']);
		$this->form_validation->set_rules('nama_projur','nama_projur','required',['required' => 'Nama ID Siswa Wajib Diisi']);
		$this->form_validation->set_rules('total','total','required',['required' => 'Total Wajib Diisi']);
	}
	public function update($id)
	{
		$where = array('id_nilai' => $id);
		$data['nilai'] = $this->db->query(
			"SELECT nilai.id_nilai, 
		siswa.nama_siswa,
		matkul.nama_matkul, 
        kelas.nama_kelas,
		projur.nama_projur, 
        nilai.total
		from nilai
        LEFT JOIN siswa ON nilai.nama_siswa = siswa.nama_siswa
		LEFT JOIN matkul ON nilai.nama_matkul = matkul.nama_matkul
		LEFT JOIN kelas ON nilai.nama_kelas = kelas.nama_kelas
        LEFT JOIN projur ON nilai.nama_projur = projur.nama_projur
		where id_nilai=$id")->result();

		$data['siswa'] 	= $this->nilai_model->tampil_data('siswa')->result();
		$data['matkul'] = $this->nilai_model->tampil_data('matkul')->result();
		$data['kelas'] 	= $this->nilai_model->tampil_data('kelas')->result();
		$data['projur'] = $this->nilai_model->tampil_data('projur')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/nilai_update',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function update_aksi()
	{
		$id_nilai		= $this->input->post('id_nilai');
		$nama_siswa 	= $this->input->post('nama_siswa');
		$nama_matkul 	= $this->input->post('nama_matkul');
		$nama_kelas 	= $this->input->post('nama_kelas');
		$nama_projur 	= $this->input->post('nama_projur');
		$total 			= $this->input->post('total');

		$data = array (
			'id_nilai' 		=> $id_nilai,
			'nama_siswa' 	=> $nama_siswa,
			'nama_matkul' 	=> $nama_matkul,
			'nama_kelas' 	=> $nama_kelas,
			'nama_projur' 	=> $nama_projur,
			'total' 		=> $total
		);
		$where = array(
			'id_nilai' 		=> $id_nilai
		);
		$this->nilai_model->update_data($where,$data,'nilai');
		$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil diperbarui.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/nilai');
	}
	public function delete($id)
	{
		$where = array('id_nilai' => $id);
		$this->nilai_model->hapus_data($where,'nilai');
		$this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">Data berhasil dihapus.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/nilai');
	}
	public function cetak()
	{
		$data['nilai'] = $this->nilai_model->tampil_data("nilai")->result();
		$this->load->view('administrator/print_nilai',$data);
	}
}
?>