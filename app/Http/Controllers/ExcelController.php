<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
 
class Excel extends CI_Controller {
    function __construct(){
        parent::__construct();
        $this->load->library(array('PHPExcel','PHPExcel/IOFactory'));
    }
    public function index()
    {
        $this->load->view('absensi/import_absensi');
    }

     public function upload(){
	  $fileName = $this->input->post('file', TRUE);

	  $config['upload_path'] = './assets/upload/'; 
	  $config['file_name'] = $fileName;
	  $config['allowed_types'] = 'xls|xlsx|csv|ods|ots';
	  $config['max_size'] = 10000;

	  $this->load->library('upload', $config);
	  $this->upload->initialize($config); 
	  
	  if (!$this->upload->do_upload('file')) {
	   $error = array('error' => $this->upload->display_errors());
	   $this->session->set_flashdata('msg','Ada kesalah dalam upload'); 
	   redirect('Welcome'); 
	  } else {
	   $media = $this->upload->data();
	   $inputFileName = 'assets/upload/'.$media['file_name'];
	   
	   try {
	    $inputFileType = IOFactory::identify($inputFileName);
	    $objReader = IOFactory::createReader($inputFileType);
	    $objPHPExcel = $objReader->load($inputFileName);
	   } catch(Exception $e) {
	    die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
	   }

	   $sheet = $objPHPExcel->getSheet(0);
	   $highestRow = $sheet->getHighestRow();
	   $highestColumn = $sheet->getHighestColumn();

	   for ($row = 2; $row <= $highestRow; $row++){  
	     $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,
	       NULL,
	       TRUE,
	       FALSE);

		 $data = array(
	     "absensi_id"=> '',
	     "user_id"=> $rowData[0][0],
	     "date"=> $rowData[0][1],
	     "time_in"=> $rowData[0][2],
	     "time_out"=> $rowData[0][3],
	     "absensi"=> 'H'
	    );
	    $this->db->insert("absensi",$data);
	   } 
	   	// delet file
        unlink($inputFileName);

	   $this->session->set_flashdata('msg','Berhasil upload ...!!'); 
	   redirect('absensi/data_absensi');
	  }  
	 } 
}
?>