<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class item extends CI_Controller {

	function __construct()
    {
        parent::__construct();
        check_not_login();
        $this->load->model(['item_m']);

	}

	
	public function index()
	{
		$data['row'] = $this->item_m->get();
		$this->template->load('template', 'product/item/item_data', $data);
	}

	public function stock()
	{
		$data['row'] = $this->item_m->get()->result();
		$data['can_edit'] = ($this->fungsi->user_login() && (int)$this->fungsi->user_login()->level === 1);
		$this->template->load('template', 'product/item/item_stock', $data);
	}

	public function update_stock()
	{
		$user = $this->fungsi->user_login();
		if(!$user || (int)$user->level !== 1) {
			$this->output->set_content_type('application/json')->set_output(json_encode(['success' => false, 'message' => 'Hanya admin yang dapat mengubah stok']));
			return;
		}
		$id = (int)$this->input->post('id');
		$stock = (int)$this->input->post('stock');
		if($stock < 0) { $stock = 0; }
		$item = $this->item_m->get($id)->row();
		if(!$item) {
			$this->output->set_content_type('application/json')->set_output(json_encode(['success' => false, 'message' => 'Barang tidak ditemukan']));
			return;
		}
		$old = (int)$item->stock;
		$affected = $this->item_m->set_stock($id, $stock);
		$this->fungsi->log_activity('update', 'item', $id, 'Ubah stok '.$item->name.': '.$old.' -> '.$stock);
		$this->output->set_content_type('application/json')->set_output(json_encode(['success' => $affected > 0, 'stock' => $stock]));
	}

	public function add() {
		require_admin();
		$item =  new stdClass();
		$item->item_id = null;
        $item->barcode = null;
        $item->name = null;
		$item->price = null;
        $item->stock = null;

		$data = array(
			'page' => 'add',
            'row' => $item,
		);
		$this->template->load('template', 'product/item/item_form', $data);
	}

	public function edit($id)
	{
		require_admin();
		$query = $this->item_m->get($id);
		if($query->num_rows() > 0 ) {
			$item = $query->row();

			$data = array(
				'page' => 'edit',
				'row' => $item,
			);
			$this->template->load('template', 'product/item/item_form', $data);
		} else {
			$this->session->set_flashdata('error', 'Data tidak ditemukan');
			redirect('item');
		}
	}

	public function process()
	{
		require_admin();
		$post = $this->input->post(null, TRUE);
		if(isset($_POST['add'])) {
			// Auto generate barcode if not provided
			if(empty($post['barcode'])) {
				$this->item_m->add($post);
				$this->fungsi->log_activity('create', 'item', null, 'Tambah barang');
				if($this->db->affected_rows() > 0) {
					$this->session->set_flashdata('success', '<strong>Selamat,</strong> Data berhasil disimpan');
				}
				redirect('item');
			} else {
				if($this->item_m->check_barcode($post['barcode'])->num_rows() > 0) {
					$this->session->set_flashdata('error', "Barcode $post[barcode] sudah dipakai barang lain");
					redirect('item');
				} else {
					$this->item_m->add($post);
					$this->fungsi->log_activity('create', 'item', null, 'Tambah barang');
					if($this->db->affected_rows() > 0) {
						$this->session->set_flashdata('success', '<strong>Selamat,</strong> Data berhasil disimpan');
					}
					redirect('item');
				}
			}

		} else if(isset($_POST['edit'])) {
			$this->item_m->edit($post);
			$this->fungsi->log_activity('update', 'item', $post['id'], 'Edit barang');
			if($this->db->affected_rows() > 0) {
				$this->session->set_flashdata('success', '<strong>Selamat,</strong> Data berhasil disimpan');
			}
			redirect('item');
		}
	}



	public function export_pdf()
	{
		$data['row'] = $this->item_m->get()->result();
		$this->load->view('product/item/item_export_print', $data);
	}

	public function export_excel()
	{
		$rows = $this->item_m->get()->result();
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		$__st = $this->fungsi->get_setting();
		$shop = ($__st && !empty($__st->shop_name)) ? $__st->shop_name : 'Toko';

		$sheet->setCellValue('A1', 'Data Barang '.$shop);
		$sheet->mergeCells('A1:E1');
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

		$headers = ['No', 'Barcode', 'Nama Barang', 'Harga', 'Tanggal Input'];
		$col = 'A';
		foreach($headers as $h) {
			$sheet->setCellValue($col.'3', $h);
			$sheet->getStyle($col.'3')->getFont()->setBold(true);
			$col++;
		}

		$no = 1;
		$r = 4;
		foreach($rows as $d) {
			$sheet->setCellValue('A'.$r, $no++);
			$sheet->setCellValue('B'.$r, $d->barcode);
			$sheet->setCellValue('C'.$r, $d->name);
			$sheet->setCellValue('D'.$r, $d->price);
			$sheet->setCellValue('E'.$r, !empty($d->created) ? date('d/m/Y', strtotime($d->created)) : '-');
			$r++;
		}

		$sheet->getStyle('D4:D'.$r)->getNumberFormat()->setFormatCode('#,##0');
		foreach(range('A','E') as $c) {
			$sheet->getColumnDimension($c)->setAutoSize(true);
		}

		$filename = 'Data_Barang_'.date('Ymd_His').'.xlsx';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
	}

	public function del($id)
	{
		require_admin();
		$this->item_m->del($id);
		$this->fungsi->log_activity('delete', 'item', $id, 'Hapus barang');
		if($this->db->affected_rows() > 0) {
            $this->session->set_flashdata('success', '<strong>Selamat,</strong> Data berhasil dihapus');
        }
            redirect('item');
	}

	public function download_template() {
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Nama Barang');
		$sheet->setCellValue('B1', 'Harga');
		
		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$filename = 'template_barang.xlsx';
		
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="'. $filename .'"'); 
		header('Cache-Control: max-age=0');
		
		$writer->save('php://output');
	}

	public function import() {
		require_admin();
		if(isset($_FILES['file']['name'])) {
			$path = $_FILES['file']['tmp_name'];
			try {
				$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
				$sheet = $spreadsheet->getActiveSheet();
				$rows = $sheet->toArray();
				
				$count = 0;
				$success = 0;
				$failed = 0;

				foreach($rows as $key => $row) {
					if($key == 0) continue; // skip header
					
					$name = $row[0];
					$price = $row[1];
					
					if($name && $price) {
						$data = [
							'barcode' => null, // will be generated in model
							'product_name' => $name,
							'price' => $price
						];
						$this->item_m->add($data);
						$success++;
					}
				}
				
				if($success > 0) {
					$this->fungsi->log_activity('import', 'item', null, "Import $success barang");
				}
				echo json_encode(['success' => true, 'message' => "Berhasil import $success data. Gagal/Duplikat: $failed"]);
			} catch(Exception $e) {
				echo json_encode(['success' => false, 'message' => 'Gagal memproses file: ' . $e->getMessage()]);
			}
		} else {
			 echo json_encode(['success' => false, 'message' => 'File tidak ditemukan']);
		}
	}

	function barcode_qrcode($id) {
		$data['row'] = $this->item_m->get($id)->row();
		$this->template->load('template', 'product/item/barcode_qrcode', $data);
	}

	function barcode_print($id) {
		$data['row'] = $this->item_m->get($id)->row();
		$this->load->view('product/item/barcode_print', $data);
	}

	function qrcode_print($id) {
		$data['row'] = $this->item_m->get($id)->row();
		$this->load->view('product/item/qrcode_print', $data);
	}

	function barcode_print_all() {
		$data['row'] = $this->item_m->get()->result();
		$this->load->view('product/item/barcode_print_all', $data);
	}

	function qrcode_print_all() {
		$data['row'] = $this->item_m->get()->result();
		$this->load->view('product/item/qrcode_print_all', $data);
	}
}
