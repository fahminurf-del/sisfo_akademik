<?php 

class Guru extends CI_Controller
{
	public function index()
	{
		$data['guru'] = $this->guru_model->tampil_data()->result();
		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/guru',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function input()
	{
		$data = array(
			'id_guru' 		=> set_value('id_guru'),
			'kode_guru' 	=> set_value('kode_guru'),
			'nama_guru' 	=> set_value('nama_guru'),
			'tgl_lahir' 	=> set_value('tgl_lahir'),
			'alamat' 		=> set_value('alamat'),
			'no_hp' 		=> set_value('no_hp'),
			'jenis_kelamin' => set_value('jenis_kelamin'),
			'agama' 		=> set_value('agama'),
			'nip' 			=> set_value('nip'),
			'foto' 			=> set_value('foto'),
					);
			$this->load->view('templates_administrator/header');
			$this->load->view('templates_administrator/sidebar');
			$this->load->view('administrator/guru_form',$data);
			$this->load->view('templates_administrator/footer');
	}
	
	public function input_aksi()
	{
		$this->_rules();
		if($this->form_validation->run () == FALSE){
			$this->input();
		}else {
			$data = array (
				'kode_guru' 	=> $this->input->post('kode_guru', TRUE),
				'nama_guru' 	=> $this->input->post('nama_guru', TRUE),
				'tgl_lahir' 	=> $this->input->post('tgl_lahir', TRUE),
				'alamat' 		=> $this->input->post('alamat', TRUE),
				'no_hp' 		=> $this->input->post('no_hp', TRUE),
				'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE),
				'agama' 		=> $this->input->post('agama', TRUE),
				'nip' 			=> $this->input->post('nip', TRUE),
				'foto' 			=> $this->input->post('foto', TRUE),
			);
				$this->guru_model->input_data($data);
				$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil ditambahkan.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
				redirect('administrator/guru');
		}

	}
	public function _rules(){
		$this->form_validation->set_rules('kode_guru','kode_guru','required',['required' => 'Kode guru Wajib Diisi']);
		$this->form_validation->set_rules('nama_guru','nama_guru','required',['required' => 'Nama guru Wajib Diisi']);
		$this->form_validation->set_rules('tgl_lahir','tgl_lahir','required',['required' => 'Tanggal Lahir Wajib Diisi']);
		$this->form_validation->set_rules('alamat','alamat','required',['required' => 'Alamat Wajib Diisi']);
		$this->form_validation->set_rules('no_hp','no_hp','required',['required' => 'No.HP Diisi']);
		$this->form_validation->set_rules('jenis_kelamin','jenis_kelamin','required',['required' => 'Jenis Kelamin Wajib Diisi']);
		$this->form_validation->set_rules('agama','agama','required',['required' => 'Agama Wajib Diisi']);
		$this->form_validation->set_rules('nip','nip','required',['required' => 'NIP guru Wajib Diisi']);
		$this->form_validation->set_rules('foto','foto','required',['required' => 'Foto Wajib Diisi']);
	}
	public function update($id){
		$where = array('id_guru' => $id);
		$data['guru'] = $this->guru_model->edit_data($where,'guru')->result();

		$this->load->view('templates_administrator/header');
		$this->load->view('templates_administrator/sidebar');
		$this->load->view('administrator/guru_update',$data);
		$this->load->view('templates_administrator/footer');
	}
	public function update_aksi()
	{
		$id 			= $this->input->post('id_guru');
		$kode_guru 		= $this->input->post('kode_guru');
		$nama_guru 		= $this->input->post('nama_guru');
		$tgl_lahir 		= $this->input->post('tgl_lahir');
		$alamat 		= $this->input->post('alamat');
		$no_hp	 		= $this->input->post('no_hp');
		$jenis_kelamin 	= $this->input->post('jenis_kelamin');
		$agama 			= $this->input->post('agama');
		$nip 			= $this->input->post('nip');
		$foto 			= $this->input->post('foto');

		$data = array (
			'kode_guru' 	=> $kode_guru,
			'nama_guru' 	=> $nama_guru,
			'tgl_lahir' 	=> $tgl_lahir,
			'alamat' 		=> $alamat,
			'no_hp' 		=> $no_hp,
			'jenis_kelamin' => $jenis_kelamin,
			'agama' 		=> $agama,
			'nip' 			=> $nip,
			'foto' 			=> $foto
		);
		$where = array(
			'id_guru' => $id
		);
		$this->guru_model->update_data($where,$data,'guru');
		$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil diperbarui.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/guru');
	}
	public function delete($id)
	{
		$where = array('id_guru' => $id);
		$this->guru_model->hapus_data($where,'guru');
		$this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">Data berhasil dihapus.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span>
  					</button>
					</div>');
		redirect('administrator/guru');
	}
}
?>