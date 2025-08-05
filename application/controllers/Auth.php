<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */


	public function __construct()
	{
		parent::__construct();

		$this->load->model('table_model', 'table');
		// $this->load->model('Model_nm_transaksi', 'nm_transaksi');
		// $this->load->model('Model_log_transaksi', 'tr_log');
		date_default_timezone_set('Asia/Jakarta');
	}
	public function index()
	{
		$this->load->view('templates/header');
		$this->load->view('templates/sidebar');
		$this->load->view('templates/navbar');
		$this->load->view('index');
		$this->load->view('templates/footer');
	}

	public function getList()
	{
		$data['roomMeeting'] = $this->table->getListRoomMeeting();

		$this->load->view('templates/header');
		$this->load->view('templates/sidebar');
		$this->load->view('templates/navbar');
		$this->load->view('index', $data);
		$this->load->view('templates/footer');
	}
	public function bookRoom()
	{
		$data['unit'] = $this->table->getListUnit();
		$data['roomMeeting'] = $this->table->getListRoom();

		$this->load->view('templates/header');
		$this->load->view('templates/sidebar');
		$this->load->view('templates/navbar');
		$this->load->view('create_Room', $data);
		$this->load->view('templates/footer');
	}
	public function getPeserta()
	{
		$room = $this->input->post('room');
		$result = $this->table->getPesertabyRoom();
		header('Content-Type: application/json');
		echo json_encode($result);
	}
}
