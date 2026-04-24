<?php 

class mapel extends CI_Controller
{
	public function index()
	{
		$data['mapel'] = $this->mapel_model->tampil_data('mapel')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/mapel',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function input()
	{
		$data = array(
			'kode_mapel' 	=> set_value('kode_mapel'),
			'nama_mapel' 	=> set_value('nama_mapel'),
			'tahun_akademik'=> set_value('tahun_akademik'),
			'nama_projur' 	=> set_value('nama_projur'),
					);
			$this->load->view('templates_administrator/header');
			$this->load->view('templates_administrator/sidebar');
			$this->load->view('administrator/mapel',$data);
			$this->load->view('templates_administrator/footer');
	}
	public function tambah_mapel()
	{
		$data['tahun_akademik'] = $this->mapel_model->tampil_data('tahun_akademik')->result();
		$data['projur']			= $this->mapel_model->tampil_data('projur')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/mapel_form',$data);
		$this->load->view('templates_administrator/footer');
	}
	
	public function input_aksi()
	{
		$this->_rules();
		if($this->form_validation->run () == FALSE){
			$this->tambah_mapel();
		}else {

			$kode_mapel		= $this->input->post('kode_mapel');
			$nama_mapel 	= $this->input->post('nama_mapel');
			$tahun_akademik = $this->input->post('tahun_akademik');
			$nama_projur 	= $this->input->post('nama_projur');

			$data = array (
				'kode_mapel' 	=> $kode_mapel,
				'nama_mapel' 	=> $nama_mapel,
				'tahun_akademik'=> $tahun_akademik,
				'nama_projur' 	=> $nama_projur,
				
			);
				$this->mapel_model->input_data($data,'mapel');
				$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil ditambahkan.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
				redirect('administrator/mapel');
		}

	}
	public function _rules(){
		$this->form_validation->set_rules('kode_mapel','kode_mapel','required',['required' => 'Kode mapel Wajib Diisi']);
		$this->form_validation->set_rules('nama_mapel','nama_mapel','required',['required' => 'Nama mapel Wajib Diisi']);
		$this->form_validation->set_rules('tahun_akademik','tahun_akademik','required',['required' => 'tahun_akademik Wajib Diisi']);
		$this->form_validation->set_rules('nama_projur','nama_projur','required',['required' => 'Nama projur mapel Wajib Diisi']);
	}
	public function update($id)
	{
		$where = array('id_mapel' => $id);
		$data['mapel'] = $this->db->query(
			"SELECT mapel.id_mapel,
			mapel.kode_mapel,
			mapel.nama_mapel,
			mapel.tahun_akademik,
			mapel.nama_projur
			FROM mapel
			LEFT JOIN tahun_akademik 
			ON mapel.tahun_akademik = tahun_akademik.tahun_akademik
			LEFT JOIN projur 
			ON mapel.nama_projur = projur.nama_projur
			WHERE id_mapel=$id")->result();
		$data['tahun_akademik'] = $this->mapel_model->tampil_data('tahun_akademik')->result();
		$data['projur'] 		= $this->mapel_model->tampil_data('projur')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/mapel_update',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function update_aksi()
	{
		$id				= $this->input->post('id_mapel');
		$kode_mapel 	= $this->input->post('kode_mapel');
		$nama_mapel 	= $this->input->post('nama_mapel');
		$tahun_akademik = $this->input->post('tahun_akademik');
		$nama_projur 	= $this->input->post('nama_projur');

		$data = array (
			'kode_mapel' 	=> $kode_mapel,
			'nama_mapel' 	=> $nama_mapel,
			'tahun_akademik'=> $tahun_akademik,
			'nama_projur' 	=> $nama_projur
		);
		$where = array(
			'id_mapel' => $id);
		$this->mapel_model->update_data($where,$data,'mapel');
		$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil diperbarui.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/mapel');
	}
	public function delete($id)
	{
		$where = array('id_mapel' => $id);
		$this->mapel_model->hapus_data($where,'mapel');
		$this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">Data berhasil dihapus.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/mapel');
	}
}
?>