<?php 

class Kelas extends CI_Controller
{
	public function index()
	{
		$data['kelas'] = $this->kelas_model->tampil_data('kelas')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/kelas',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function input()
	{
		$data = array(
			'id_kelas' 		 => set_value('id_kelas'),
			'nama_kelas' 	 => set_value('nama_kelas'),
			'nama_projur' 	 => set_value('nama_projur'),
			'nama_guru' 	 => set_value('nama_guru'),
			'jumlah' 		 => set_value('jumlah'),
			'tahun_akademik' => set_value('tahun_akademik'),
					);
			$this->load->view('templates_administrator/header');
			$this->load->view('templates_administrator/sidebar');
			$this->load->view('administrator/kelas',$data);
			$this->load->view('templates_administrator/footer');
	}
	public function tambah_kelas()
	{
		$data['guru'] 			= $this->kelas_model->tampil_data('guru')->result();
		$data['projur']			= $this->kelas_model->tampil_data('projur')->result();
		$data['tahun_akademik']	= $this->kelas_model->tampil_data('tahun_akademik')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/kelas_form',$data);
		$this->load->view('templates_administrator/footer');
	}
	
	public function input_aksi()
	{
		$this->_rules();
		if($this->form_validation->run () == FALSE){
			$this->tambah_kelas();
		}else {
			$nama_kelas		= $this->input->post('nama_kelas');
			$nama_projur 	= $this->input->post('nama_projur');
			$nama_guru 		= $this->input->post('nama_guru');
			$jumlah 		= $this->input->post('jumlah');		
			$tahun_akademik = $this->input->post('tahun_akademik');

			$data = array (
				'nama_kelas' 	 => $nama_kelas,
				'nama_projur'    => $nama_projur,
				'nama_guru'		 => $nama_guru,
				'jumlah'		 => $jumlah,
				'tahun_akademik' => $tahun_akademik,
				
			);
				$this->kelas_model->input_data($data,'kelas');
				$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil ditambahkan.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
				redirect('administrator/kelas');
		}

	}
	public function _rules(){
		$this->form_validation->set_rules('nama_kelas','nama_kelas','required',['required' => 'Nama kelas Wajib Diisi']);
		$this->form_validation->set_rules('jumlah','jumlah','required',['required' => 'Nama projur kelas Wajib Diisi']);
	}
	public function update($id)
	{
		$where = array('id_kelas' => $id);
		$data['kelas'] = $this->db->query(
							"SELECT DISTINCT kelas.id_kelas, 
							kelas.nama_kelas,
							projur.nama_projur,
							guru.nama_guru, 
					        kelas.jumlah,
					        tahun_akademik.tahun_akademik
							from kelas
					        RIGHT JOIN projur ON kelas.nama_projur 			  = projur.nama_projur
							RIGHT JOIN guru ON kelas.nama_guru 				  = guru.nama_guru
							RIGHT JOIN tahun_akademik ON kelas.tahun_akademik = tahun_akademik.tahun_akademik
							WHERE id_kelas=$id")->result();

		$data['projur'] 			= $this->kelas_model->tampil_data('projur')->result();
		$data['guru'] 				= $this->kelas_model->tampil_data('guru')->result();
		$data['tahun_akademik'] 	= $this->kelas_model->tampil_data('tahun_akademik')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/kelas_update',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function update_aksi()
	{
		$id_kelas				= $this->input->post('id_kelas');
		$nama_kelas 			= $this->input->post('nama_kelas');
		$nama_projur 			= $this->input->post('nama_projur');
		$nama_guru 				= $this->input->post('nama_guru');
		$jumlah 				= $this->input->post('jumlah');
		$tahun_akademik 		= $this->input->post('tahun_akademik');

		$data = array (
			'id_kelas' 		=> $id_kelas,
			'nama_kelas' 	=> $nama_kelas,
			'nama_projur' 	=> $nama_projur,
			'nama_guru'		=> $nama_guru,
			'jumlah'	 	=> $jumlah,
			'tahun_akademik'=> $tahun_akademik
		);
		$where = array(
			'id_kelas' => $id_kelas
		);
		$this->kelas_model->update_data($where,$data,'kelas');
		$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil diperbarui.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/kelas');
	}
	public function delete($id)
	{
		$where = array('id_kelas' => $id);
		$this->kelas_model->hapus_data($where,'kelas');
		$this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">Data berhasil dihapus.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/kelas');
	}
}
?>