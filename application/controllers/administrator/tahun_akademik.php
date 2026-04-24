<?php 

class Tahun_akademik extends CI_Controller
{
	public function index()
	{
		$data['tahun_akademik'] = $this->tahun_akademik_model->tampil_data('tahun_akademik')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/tahun_akademik',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function input()
	{
		$data = array(
			'id_tahun' 				=> set_value('id_tahun'),
			'tahun_akademik' 		=> set_value('tahun_akademik'),
			'jenis_tahun_akademik' 	=> set_value('jenis_tahun_akademik'),
							);
			$this->load->view('templates_administrator/header');
			$this->load->view('templates_administrator/sidebar');
			$this->load->view('administrator/tahun_akademik',$data);
			$this->load->view('templates_administrator/footer');
	}
	public function tambah_tahun_akademik()
	{
		$data['tahun_akademik'] = $this->tahun_akademik_model->tampil_data('tahun_akademik')->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/tahun_akademik_form',$data);
		$this->load->view('templates_administrator/footer');
	}
	
	public function tambah_tahun_akademik_aksi()
	{
		$this->_rules();
		if($this->form_validation->run() == FALSE)
		{
			$this->tambah_tahun_akademik();
		}else {
			$tahun_akademik 		= $this->input->post('tahun_akademik');
			$jenis_tahun_akademik	= $this->input->post('jenis_tahun_akademik');
						 
			$data = array (
				'tahun_akademik' 		=> $tahun_akademik,
				'jenis_tahun_akademik' 	=> $jenis_tahun_akademik,
			);
				$this->tahun_akademik_model->insert_data($data,'tahun_akademik');
				$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil ditambahkan.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
				redirect('administrator/tahun_akademik');
		}

	}
	public function _rules()
	{
		$this->form_validation->set_rules('tahun_akademik','tahun_akademik','required',['required' => 'Nama tahun_akademik Wajib Diisi']);
		$this->form_validation->set_rules('jenis_tahun_akademik','jenis_tahun_akademik','required',['required' => 'Nama Program Jurusan Wajib Diisi']);
	}
	public function update($id)
	{
		$where = array('id_tahun_akademik' => $id);
		$data['tahun_akademik'] = $this->db->query("select * from  tahun_akademik
		 where kls.id_tahun_akademik = '$id'")->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/tahun_akademik_update',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function update_aksi()
	{
		$id 					= $this->input->post('id_tahun_akademik');
		$tahun_akademik 		= $this->input->post('tahun_akademik');
		$jenis_tahun_akademik 	= $this->input->post('jenis_tahun_akademik');

		$data = array (
			'tahun_akademik' 		=> $tahun_akademik,
			'jenis_tahun_akademik'	=> $jenis_tahun_akademik,
			
		);
		$where = array(
			'id_tahun_akademik' 		=> $id
		);
		$this->tahun_akademik_model->update_data($where,$data,'tahun_akademik');
		$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil diperbarui.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/tahun_akademik');
	}
	public function delete($id)
	{
		$where = array('id_tahun_akademik' => $id);
		$this->tahun_akademik_model->hapus_data($where,'tahun_akademik');
		$this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">Data berhasil dihapus.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/tahun_akademik');
	}
}
?>