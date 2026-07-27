<?php 

// defined('BASEPATH') or exit('file tidak ditemukan s');

class Action extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_home');
        $this->load->model('m_models');
    }

    function inputKategori()
    {
        $nama = $this->input->post('nama');
        if (isset($nama)) {
            $tabel = "kategori";
            $data = array(
                'nama' => $nama
            );
            $this->m_home->input($tabel, $data);
            redirect('sarana/inputKategori');
        }
    }
    function inputLokasi()
    {
        $nama = $this->input->post('nama');
        if (isset($nama)) {
            $tabel = "lokasi";
            $data = array(
                'nama' => $nama
            );
            $this->m_home->input($tabel, $data);
            redirect('sarana/inputLokasi');
        }
    }
    function  input_barang()
    {
        $nama = $this->input->post('nama');
        $id_kategori = $this->input->post('id_kategori');
        $lokasi = $this->input->post('lokasi');
        if (isset($id_kategori)) {
            $tabel = "barang";
            $data = array(
                'id_barang' => null,
                'id_kategori' => $id_kategori,
                'nama' => $nama

            );
            $this->m_home->input($tabel, $data);
            redirect('sarana/input_subjenis/');
        } else {
            redirect(base_url());
        }
    }
    function harga($harga)
    {
        $a = explode('.', $harga);
        $b = implode('', $a);
        return $b;
    }
    function  input_detail_barang()
    {
        $nama = $this->input->post('nama');
        $id_barang = $this->input->post('id_barang');
        $lokasi = $this->input->post('lokasi');
        $jumlah = $this->input->post('jumlah');
        $kondisi = $this->input->post('kondisi');
        $tanggal = $this->input->post('tgl_beli');
        $harga = $this->input->post('harga');
        $type = $this->input->post('type');
        $ket = $this->input->post('keterangan');
        $harga = $this->harga($harga);
        if (isset($id_barang)) {
            $tabel = "detail_barang";
            $data = array(
                'id_detail_barang' => null,
                'id_barang' => $id_barang,
                'lokasi' => $lokasi,
                'jumlah' => $jumlah,
                'kondisi' => $kondisi,
                'tgl' => $tanggal,
                'harga' => $harga,
                'type' => $type,
                'keterangan' => $ket,
                'nama' => $nama
            );
            $this->m_home->input($tabel, $data);
            redirect('sarana/inputDetail');
        } else {
            redirect(base_url());
        }
    }
    function inputArea()
    {
        $nama = $this->input->post('nama');
        if (isset($nama)) {
            $tabel = "area";
            $data = array(
                'nama' => $nama
            );
            $this->m_home->input($tabel, $data);
            redirect('sarana/dataBrrt');
        }
    }
    function inputToilet()
    {
        $nama = $this->input->post('nama');
        $id_area = $this->input->post('id_area');

        if (isset($nama)) {
            $tabel = "toilet";
            $data = array(
                'id_toilet' => null,
                'id_area' => $id_area,
                'nama' => $nama
            );
            $input = $this->m_home->input($tabel, $data);
            if ($input) {
                $this->session->set_flashdata('alert', '
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <strong>Uups</strong> data gagal di input.....
                </div>
                ');
            } else {
                $this->session->set_flashdata('alert', '
                <div class="alert alert-info">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <strong>Success!</strong> Data berhasil diinput.....
                </div>
                ');
            }

            redirect('sarana/inputToilet');
        }
    }
    function input_qct()
    {
        $tanggal = $this->input->post('tanggal');
        $id_area = $this->input->post('id_area');
        $toilet = $this->m_home->getAllWhere('toilet', array('id_area' => $id_area));

        foreach ($toilet as $t) {
            $data = array(
                'id_qct' => null,
                "id_toilet" => $t->id_toilet,
                "tanggal" => $tanggal,
                'nilai' => $this->input->post($t->id_toilet)
            );
            $input = $this->m_home->input('nilai_qct', $data);
        }
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/inputQCtoilet');
    }
    function inputKriteria()
    {
        $nama = $this->input->post('nama');
        $bobot = $this->input->post('bobot');
        $a = 0;
        foreach ($this->input->post('indikator') as $i) {
            $indikator[$a] = $i;
            $a++;
        }
        $indikator = implode(', ', $indikator);
        $data = array(
            'id_kriteria' => null,
            'nama' => $nama,
            'indikator' => $indikator,
            'bobot' => $bobot
        );
        $input = $this->m_home->input('kriteria', $data);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/inputKriteria');
    }
    function input_nilai_cek_brrt()
    {
        $tanggal = $this->input->post('tgl');
        $id_toilet = $this->input->post('id_toilet');
        $kriteria = $this->m_home->getAll('kriteria');
        $total_nilai = 0;
        foreach ($kriteria as $k) {
            $data = array(
                'id_cek' => null,
                'id_kriteria' => $k->id_kriteria,
                'id_toilet' => $id_toilet,
                'tanggal' => $tanggal,
                'nilai' => $this->input->post($k->id_kriteria)
            );
            $input = $this->m_home->input('nilai_cek_brrt', $data);
            $total_nilai += $this->input->post($k->id_kriteria);
        }


        $data_qct = array(
            'id_toilet' => $id_toilet,
            'tanggal' => $tanggal,
            'nilai' => $total_nilai
        );

        $this->m_home->input('nilai_qct', $data_qct);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/inputNilaiBT');
    }
    /* cek inventris ruang */
    function inputDataPengecekan()
    {
        $nama = $this->input->post('nama');
        $data = array(
            'id_data' => null,
            'nama' => $nama
        );
        $input = $this->m_home->input('s_data_cek_ruang', $data);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/cekInventarisRuang');
    }
    /* cek inventris ruang */
    function inputDataPengecekanKelas()
    {
        $nama = $this->input->post('nama');
        $bobot = $this->input->post('bobot');
        $data = array(
            'id_data' => null,
            'nama' => $nama,
            'bobot' => $bobot
        );
        $input = $this->m_home->input('s_data_cek_kelas', $data);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/cekInventarisKelas');
    }
    function input_cek_inventaris_ruang()
    {
        $tanggal = $this->input->post('tgl');
        $pengecek = $this->input->post('pengecek');
        $id_kamar = $this->input->post('id_kamar');
        $no = 1;
        $i = 0;
        $dataCek = $this->m_home->getAll('s_data_cek_ruang');
        $a = array();
        foreach ($dataCek as $d) {
            $data = array(
                'id_cek' => null,
                'id_kamar' => $id_kamar,
                'id_data' => $d->id_data,
                'tanggal' => $tanggal,
                'kondisi' => $this->input->post($d->id_data),
                'pengecek' => $pengecek,
                'ket' => $this->input->post('ket_' . $no),
                'tl' => $this->input->post('tl_' . $no)
            );
            //array_push($a,$data);
            //echo "id_data = ".$d->id_data."->".$this->input->post($d->id_data)."<br>";
            //echo json_encode($data);
            $this->m_home->input('s_cek_inventaris_ruang', $data);

            $no++;
        }
        //echo "id_data = ".$d->id_data."->".$this->input->post($d->id_data)."<br>";
        //echo json_encode($a);

        //$input =$this->db->insert_batch('s_cek_inventaris_ruang',$a);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }
        redirect('sarana/cekInventarisRuang');
    }

    function input_cek_inventaris_kelas()
    {
        $tanggal = $this->input->post('tgl');
        $pengecek = $this->input->post('pengecek');
        $id_kelas = $this->input->post('id_kelas');
        $no = 1;
        $i = 0;
        $dataCek = $this->m_home->getAll('s_data_cek_kelas');
        $a = array();
        foreach ($dataCek as $d) {
            $data = array(
                'id_cek' => null,
                'id_kelas' => $id_kelas,
                'id_data' => $d->id_data,
                'tanggal' => $tanggal,
                'nilai' => $this->input->post($d->id_data),
                'pengecek' => $pengecek,
                'ket' => $this->input->post('ket_' . $no),
                'tl' => $this->input->post('tl_' . $no)
            );
            //array_push($a,$data);
            //echo "id_data = ".$d->id_data."->".$this->input->post($d->id_data)."<br>";
            //echo json_encode($data);
            $this->m_home->input('s_cek_inventaris_kelas', $data);

            $no++;
        }
        //echo "id_data = ".$d->id_data."->".$this->input->post($d->id_data)."<br>";
        //echo json_encode($a);

        //$input =$this->db->insert_batch('s_cek_inventaris_ruang',$a);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }
        redirect('sarana/cekInventarisKelas');
    }
    function inputAreaBMK()
    {
        $nama = $this->input->post('nama');
        $data = array(
            'nama' => $nama
        );
        $input = $this->m_home->input('area_cek_bmk', $data);
        redirect('sarana/inputAreaBMK');
    }
    function inputAreaBK()
    {
        $nama = $this->input->post('nama');
        $data = array(
            'nama' => $nama
        );
        $input = $this->m_home->input('area_cek_bk', $data);
        redirect('sarana/inputAreaBK');
    }
    function inputIBMK()
    {
        $indikator = $this->input->post('indikator');
        $bobot = $this->input->post('bobot');
        $id_area = $this->input->post('id_area');

        if (isset($id_area)) {
            $tabel = "indikator_bmk";
            $data = array(

                'id_area' => $id_area,
                'indikator' => $indikator,
                'bobot' => $bobot
            );
            $input = $this->m_home->input($tabel, $data);
            if ($input) {
                $this->session->set_flashdata('alert', '
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <strong>Uups</strong> data gagal di input.....
                </div>
                ');
            } else {
                $this->session->set_flashdata('alert', '
                <div class="alert alert-info">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <strong>Success!</strong> Data berhasil diinput.....
                </div>
                ');
            }

            redirect('sarana/inputIndikatorBMK');
        }
    }

    function inputIBK()
    {
        $indikator = $this->input->post('indikator');
        $bobot = $this->input->post('bobot');
        $id_area = $this->input->post('id_area');

        if (isset($id_area)) {
            $tabel = "indikator_bk";
            $data = array(

                'id_area' => $id_area,
                'indikator' => $indikator,
                'bobot' => $bobot
            );
            $input = $this->m_home->input($tabel, $data);
            if ($input) {
                $this->session->set_flashdata('alert', '
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <strong>Uups</strong> data gagal di input.....
                </div>
                ');
            } else {
                $this->session->set_flashdata('alert', '
                <div class="alert alert-info">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <strong>Success!</strong> Data berhasil diinput.....
                </div>
                ');
            }

            redirect('sarana/inputIndikatorBK');
        }
    }
    function inputNilaiBMK()
    {
        $this->load->model('catatan_model');
        $ctt = $this->catatan_model;
        $nama = $this->input->post('nama');
        $tanggal = $this->input->post('tgl');
        $ini = $this->m_home->getAll('indikator_bmk');

        $ctt->input(); //input catatan

        $data = array();
        foreach ($ini as $i) {
            $d = array(
                'nama_guru' => $nama,
                'id_indikator' => $i->id_indikator,
                'nilai' => $this->input->post($i->id_indikator),
                'tanggal' => $tanggal
            );
            array_push($data, $d);
        }
        $this->m_home->inputBath('s_nilai_bmk', $data);
        redirect('sarana/cekBMK');
    }
    function inputNilaiBK()
    {
        $nama = $this->input->post('nama');
        $tanggal = $this->input->post('tgl');
        $id_kamar = $this->input->post('id_kamar');
        $total_nilai = 0;
        $ini = $this->m_home->getAll('indikator_bk');
        $ctt = $this->input->post("ctt");
        $data = array();

        $i_i = 0;
        foreach ($ini as $i) {
            $d = array(
                'nama' => $nama,
                'id_indikator' => $i->id_indikator,
                'id_kamar' => $id_kamar,
                'nilai' => $this->input->post($i->id_indikator),
                'tanggal' => $tanggal,
                "ctt" => $ctt[$i_i]
            );
            $total_nilai += $this->input->post($i->id_indikator);
            array_push($data, $d);
            $i_i++;
        }
        $data_qct = array(
            'id_kamar' => $id_kamar,
            'tanggal' => $tanggal,
            'nilai' => $total_nilai
        );
        // echo "<pre>";
        // var_dump($data);
        // echo "</pre>";
        $this->m_home->input('nilai_qct_kamar', $data_qct);
        $data1['simpan'] = $this->m_home->inputBath('s_nilai_bk', $data);
        if ($data1['simpan'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil Disimpan');
        } else {
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
        redirect(site_url('sarana/cekBK'));
        redirect('sarana/cekBK');
    }




    /* perbaikan */
    function inputPerbaikan()
    {
        $jns_rusak = $this->input->post('jns_rusak');
        $tanggal = $this->input->post('tanggal');
        $lokasi = $this->input->post('lokasi');
        $tl = $this->input->post('tl');
        $ket = $this->input->post('ket');
        $pelapor = $this->input->post("pelapor");
        /**
         * =====================================
         * upload image
         * =====================================
         */
        // $dataURL= $this->input->post('bukti', TRUE);
        // $image = base64_decode($dataURL);
        $filename = str_replace(".", "_", $this->session->userdata['nrp']) . date('YmdHis') . '.jpg';
        // $this->load->helper('path');
        // $path = set_realpath('assets/images/upload');
        // file_put_contents($path. $filename, $image); 

        $config = array(
            'upload_path' => "assets/images/upload",
            'allowed_types' => 'jpg|jpeg|JPG|JPEG|',
            'max_size' => 1024,
            'file_name' => $filename
        );
        $this->load->library("upload", $config);
        if ($this->upload->do_upload("bukti")) {
            $this->upload->data();
        }
        // =====================================

        $tabel = "s_perbaikan";
        $data = array(
            'jns_rusak' => $jns_rusak,
            'tanggal' => $tanggal,
            'lokasi' => $lokasi,
            'tl' => $tl,
            'ket' => $ket,
            'status' => 'Belum Diperbaiki',
            'bukti_rusak' => $filename,
            'input_rusak' => date('Y-m-d H:i:s'),
            'p_rusak' => $pelapor
        );

        $input = $this->m_home->input($tabel, $data);
        $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');

        redirect('sarana/dataPerbaikan', "refresh");
    }

    /* brrt kamar */

    function inputBrrtKamar()
    {
        $nama = $this->input->post('nama');
        $bobot = $this->input->post('bobot');
        $a = 0;
        foreach ($this->input->post('indikator') as $i) {
            $indikator[$a] = $i;
            $a++;
        }
        $indikator = implode(', ', $indikator);
        $data = array(
            'id_kriteria' => null,
            'nama' => $nama,
            'indikator' => $indikator,
            'bobot' => $bobot
        );
        $input = $this->m_home->input('kriteria_kamar', $data);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/brrtKamar');
    }

    function input_nilai_cek_brrt_kamar()
    {
        $tanggal = $this->input->post('tgl');
        $id_kamar = $this->input->post('id_kamar');
        $kriteria = $this->m_home->getAll('kriteria_kamar');
        foreach ($kriteria as $k) {
            $data = array(
                'id_cek' => null,
                'id_kriteria' => $k->id_kriteria,
                'id_kamar' => $id_kamar,
                'tanggal' => $tanggal,
                'nilai' => $this->input->post($k->id_kriteria)
            );
            $input = $this->m_home->input('nilai_cek_brrt_kamar', $data);
        }
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/inputKriteria');
    }
    function inputI_kelompok()
    {
        $id_bidang = $this->input->post('id_bidang');
        $nama = $this->input->post('nama');
        $table = 'i_kelompok';
        $data = array(
            'id_bidang' => $id_bidang,
            'nama' => $nama,
            'status' => 'on'
        );
        $input = $this->m_home->input($table, $data);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/master_inven');
    }
    function inputBidang()
    {
        $id_gol = $this->input->post('id_gol');
        $nama = $this->input->post('nama');
        $table = "i_bidang";
        $data = array(
            'id_gol' => $id_gol,
            'nama' => $nama,
            'status' => 'on'
        );
        $input = $this->m_home->input($table, $data);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/master_inven');
    }
    function inputSub1()
    {
        $id_kelompok = $this->input->post('id_kelompok');
        $nama = $this->input->post('nama');
        $table = "i_sub_kel_1";
        $data = array(
            'id_kelompok' => $id_kelompok,
            'nama' => $nama,
            'status' => 'on'
        );
        $input = $this->m_home->input($table, $data);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/master_inven');
    }
    function inputSub2()
    {
        $id_sub_kel1 = $this->input->post('id_sub_kel1');
        $nama = $this->input->post('nama');
        $table = "i_sub_kel_2";
        $data = array(
            'id_sub_kel1' => $id_sub_kel1,
            'nama' => $nama,
            'status' => 'on'
        );
        $input = $this->m_home->input($table, $data);
        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/master_inven');
    }
    function coba()
    {
        $this->load->model("sarana/iRegisBarangModel");
        $MRegis = $this->iRegisBarangModel;
        $jml_barang = 10;
        if ($jml_barang != 0) {
            $no_urut = $MRegis->getNoUrut();
            for ($i = 0; $i < $jml_barang; $i++) {
                echo $code_barang = $MRegis->createCB(0, 0, 0, 0, 0, $no_urut) . "<br>";
                $no_urut++;
            }
        }
        echo date("Y-m-d H:i:s");
    }
    function inputRegisBarang()
    {
        // $table="i_regis_barang";
        $this->load->model("sarana/iRegisBarangModel");
        $MRegis = $this->iRegisBarangModel;
        $id_gol = $this->input->post('id_golongan');
        $id_bidang = $this->input->post('id_bidang');
        $id_kel = $this->input->post('id_kel');
        $id_sub_1 = $this->input->post('id_sub_1');
        $id_sub_2 = $this->input->post('id_sub_2');
        $code_barang = $this->input->post('code');
        $nama = $this->input->post('nama');
        $lokasi = $this->input->post('lokasi');
        $umur = $this->input->post('umur');

        $no_register = $this->input->post("no_regis");
        $luas_m2 = $this->input->post("luas_m2");
        $tahun_pengadaan = $this->input->post("tahun_pengadaan");
        $alamat = $this->input->post("alamat");
        $status_tanah = $this->input->post("status_tanah");
        $tgl_sertifikat = $this->input->post("tgl_sertifikat");
        $no_sertifikat = $this->input->post("no_sertifikat");
        $penggunaan = $this->input->post("penggunaan");
        $asal_usul = $this->input->post("asal_usul");

        $judul = $this->input->post("judul");
        $spesifikasi = $this->input->post("spesifikasi");
        $pencipta = $this->input->post("pencipta");
        $asal_daerah = $this->input->post("asal_daerah");
        $bahan = $this->input->post("bahan");
        $jenis_tum = $this->input->post("jenis");
        $ukuran_tum = $this->input->post("ukuran");
        $jumlah = $this->input->post("jumlah");
        $kondisi_bangunan = $this->input->post("kondisi_bangunan");
        $b_tingkat = $this->input->post("bertingkat");
        $b_beton = $this->input->post("beton");
        $luas_lantai = $this->input->post("luas_lantai");
        $no_kode_tanah = $this->input->post("no_kode_tanah");
        $panjang = $this->input->post("panjang");
        $lebar = $this->input->post("lebar");
        $merk = $this->input->post("merk");
        $ukuran_cc = $this->input->post("ukuran_cc");
        $no_pabrik = $this->input->post("no_pabrik");
        $no_rangka = $this->input->post("no_rangka");
        $no_mesin = $this->input->post("no_mesin");
        $no_polisi = $this->input->post("no_polisi");
        $no_bpkb = $this->input->post("no_bpkb");
        $harga = $this->input->post("harga");
        $ket = $this->input->post("ket");
        $konstruksi = $this->input->post("konstruksi");
        $jml_barang = $this->input->post("jml_barang");

        /* explode and implo */
        // $h1 = explode('.',$harga);
        // $harga = implode('',$h1);
        /* ============================== */
        $table = "i_regis_barang";
        $data_input = array();
        if ($id_gol == '1') {
            if ($jml_barang != 0) {
                $no_urut = $MRegis->getNoUrut();
                for ($i = 0; $i < $jml_barang; $i++) {
                    $new_code_barang = $MRegis->createCB(
                        $id_gol,
                        $id_bidang,
                        $id_kel,
                        $id_sub_1,
                        $id_sub_2,
                        $no_urut
                    );
                    $data1 = array(
                        'id_gol'          => $id_gol,
                        'id_bidang'       => $id_bidang,
                        'id_kelompok'     => $id_kel,
                        'id_sub_kel_1'    => $id_sub_1,
                        'id_sub_kel_2'    => $id_sub_2,
                        'code_barang'     => $new_code_barang,
                        'nama'            => $nama,
                        'no_register'     => $no_register,
                        'luas_m2'         => $luas_m2,
                        'tahun_pengadaan' => $tahun_pengadaan,
                        'alamat'          => $alamat,
                        'status_tanah'    => $status_tanah,
                        'tgl_sertifikat'  => $tgl_sertifikat,
                        'no_sertifikat'   => $no_sertifikat,
                        'penggunaan'      => $penggunaan,
                        'asal_usul'       => $asal_usul,
                        'harga'           => $harga,
                        'ket'             => $ket,
                        'lokasi'          => $lokasi,
                        'umur'             => $umur,
                        "curent_date" => date("Y-m-d H:i:s")
                    );
                    array_push($data_input, $data1);
                    $no_urut++;
                }
            }
        } else if ($id_gol == '2') {
            if ($jml_barang != 0) {
                $no_urut = $MRegis->getNoUrut();
                for ($i = 0; $i < $jml_barang; $i++) {
                    $new_code_barang = $MRegis->createCB(
                        $id_gol,
                        $id_bidang,
                        $id_kel,
                        $id_sub_1,
                        $id_sub_2,
                        $no_urut
                    );
                    $data2 = array(
                        'id_gol'          => $id_gol,
                        'id_bidang'       => $id_bidang,
                        'id_kelompok'     => $id_kel,
                        'id_sub_kel_1'    => $id_sub_1,
                        'id_sub_kel_2'    => $id_sub_2,
                        'code_barang'     => $new_code_barang,
                        'nama'            => $nama,
                        'no_register'     => $no_register,
                        'merk'            => $merk,
                        'bahan'           => $bahan,
                        'tahun_pengadaan' => $tahun_pengadaan,
                        'no_pabrik'       => $no_pabrik,
                        'no_rangka'       => $no_rangka,
                        'no_mesin'        => $no_mesin,
                        'no_polisi'       => $no_polisi,
                        'asal_usul'       => $asal_usul,
                        'harga'           => $harga,
                        'ket'             => $ket,
                        'lokasi'          => $lokasi,
                        'umur'              => $umur,
                        "curent_date" => date("Y-m-d H:i:s")
                    );
                    array_push($data_input, $data2);
                    $no_urut++;
                }
            }
        } else if ($id_gol == '3') {
            if ($jml_barang != 0) {
                $no_urut = $MRegis->getNoUrut();
                for ($i = 0; $i < $jml_barang; $i++) {
                    $new_code_barang = $MRegis->createCB(
                        $id_gol,
                        $id_bidang,
                        $id_kel,
                        $id_sub_1,
                        $id_sub_2,
                        $no_urut
                    );
                    $data3 = array(
                        'id_gol'          => $id_gol,
                        'id_bidang'       => $id_bidang,
                        'id_kelompok'     => $id_kel,
                        'id_sub_kel_1'    => $id_sub_1,
                        'id_sub_kel_2'    => $id_sub_2,
                        'code_barang'     => $new_code_barang,
                        'nama'            => $nama,
                        'no_register'     => $no_register,
                        'kondisi_bangunan' => $kondisi_bangunan,
                        'b_tingkat'       => $b_tingkat,
                        'b_beton'         => $b_beton,
                        'luas_lantai'     => $luas_lantai,
                        'alamat'          => $alamat,
                        'no_sertifikat'   => $no_sertifikat,
                        'tgl_sertifikat'  => $tgl_sertifikat,
                        'luas_m2'         => $luas_m2,
                        'status_tanah'    => $status_tanah,
                        'no_kode_tanah'   => $no_kode_tanah,
                        'asal_usul'       => $asal_usul,
                        'harga'           => $harga,
                        'ket'             => $ket,
                        'lokasi'          => $lokasi,
                        'umur'              => $umur,
                        "curent_date" => date("Y-m-d H:i:s")
                    );
                    array_push($data_input, $data3);
                    $no_urut++;
                }
            }
        } else if ($id_gol == '4') {
            if ($jml_barang != 0) {
                $no_urut = $MRegis->getNoUrut();
                for ($i = 0; $i < $jml_barang; $i++) {
                    $new_code_barang = $MRegis->createCB(
                        $id_gol,
                        $id_bidang,
                        $id_kel,
                        $id_sub_1,
                        $id_sub_2,
                        $no_urut
                    );
                    $data4 = array(
                        'id_gol'          => $id_gol,
                        'id_bidang'       => $id_bidang,
                        'id_kelompok'     => $id_kel,
                        'id_sub_kel_1'    => $id_sub_1,
                        'id_sub_kel_2'    => $id_sub_2,
                        'code_barang'     => $new_code_barang,
                        'nama'            => $nama,
                        'no_register'     => $no_register,
                        'konstruksi'      => $konstruksi,
                        'panjang'         => $panjang,
                        'lebar'           => $lebar,
                        'luas_m2'         => $luas_m2,
                        'alamat'          => $alamat,
                        'no_sertifikat'   => $no_sertifikat,
                        'tgl_sertifikat'  => $tgl_sertifikat,
                        'status_tanah'    => $status_tanah,
                        'no_kode_tanah'   => $no_kode_tanah,
                        'asal_usul'       => $asal_usul,
                        'harga'           => $harga,
                        'kondisi_bangunan' => $kondisi_bangunan,
                        'ket'             => $ket,
                        'lokasi'          => $lokasi,
                        'umur'              => $umur,
                        "curent_date" => date("Y-m-d H:i:s")
                    );
                    array_push($data_input, $data4);
                    $no_urut++;
                }
            }
        } else if ($id_gol == '5') {
            if ($jml_barang != 0) {
                $no_urut = $MRegis->getNoUrut();
                for ($i = 0; $i < $jml_barang; $i++) {
                    $new_code_barang = $MRegis->createCB(
                        $id_gol,
                        $id_bidang,
                        $id_kel,
                        $id_sub_1,
                        $id_sub_2,
                        $no_urut
                    );
                    $data5 = array(
                        'id_gol'          => $id_gol,
                        'id_bidang'       => $id_bidang,
                        'id_kelompok'     => $id_kel,
                        'id_sub_kel_1'    => $id_sub_1,
                        'id_sub_kel_2'    => $id_sub_2,
                        'code_barang'     => $code_barang,
                        'nama'            => $nama,
                        'no_register'     => $no_register,
                        'judul'           => $judul,
                        'spesifikasi'     => $spesifikasi,
                        'asal_daerah'     => $asal_daerah,
                        'pencipta'        => $pencipta,
                        'bahan'           => $bahan,
                        'jenis_tum'       => $jenis_tum,
                        'ukuran_tum'      => $ukuran_tum,
                        'jumlah'          => $jumlah,
                        'asal_usul'       => $asal_usul,
                        'harga'           => $harga,
                        'tahun_pengadaan' => $tahun_pengadaan,
                        'ket'             => $ket,
                        'lokasi'          => $lokasi,
                        'umur'              => $umur,
                        "curent_date" => date("Y-m-d H:i:s")
                    );
                    array_push($data_input, $data5);
                    $no_urut++;
                }
            }
        }

        // $input = $this->m_home->input("i_regis_barang", $data);
        $input = $MRegis->saveBach($data_input);

        if ($input) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di input.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil diinput.....
            </div>
            ');
        }

        redirect('sarana/input_inven');
    }
    function index()
    {
        redirect(base_url());
    }
    /*==================== update============
            ||        ||
            ||        ||
            ||        ||
            ||        ||
            ||        ||
            ||        ||
              ======== 
    
    */
    function updatePerbaikan()
    {
        $tanggal = $this->input->post('tanggal');
        $id = $this->input->post('jns_rusak');
        // $pelapor =$this->input->post("pelapor");
        $pelapor = $this->input->post('pelapor');


        /**
         * =====================================
         * upload image
         * =====================================
         */
        // $dataURL= $this->input->post('bukti', TRUE);
        // $image = base64_decode($dataURL);
        $filename = str_replace(".", "_", $this->session->userdata['nrp']) . date('YmdHis') . '.jpg';
        // $this->load->helper('path');
        // $path = set_realpath('assets/images/upload');
        // file_put_contents($path. $filename, $image); 

        $config = array(
            'upload_path' => "assets/images/upload",
            'allowed_types' => 'jpg|jpeg|JPG|JPEG|',
            'max_size' => 1024,
            'file_name' => $filename
        );
        $this->load->library("upload", $config);
        if ($this->upload->do_upload("bukti")) {
            $this->upload->data();
        }
        // =====================================
        $table = "s_perbaikan";
        $data = array(
            'tanggal_perbaikan' => $tanggal,
            'bukti_perbaikan' => $filename,
            'input_perbaikan' => date('Y-m-d H:i:s'),
            'status' => 'Sudah Diperbaiki',
            'p_perbaikan' => $pelapor
        );
        $where = array(
            'id_perbaikan' => $id
        );
        $up = $this->m_home->update($table, $data, $where);
        $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil Hapus.....
            </div>
            ');

        redirect('sarana/perbaikandatarusak', "refresh");
    }
    function updateIBMK()
    {
        $table = "indikator_bmk";
        $id = $this->input->post('id');
        $indikator = $this->input->post('indikator');
        $bobot = $this->input->post('bobot');
        $data = array(
            'indikator' => $indikator,
            'bobot' => $bobot
        );
        $where = array(
            'id_indikator' => $id
        );
        $up = $this->m_home->update($table, $data, $where);
        if ($up) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di Hapus.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil Hapus.....
            </div>
            ');
        }

        redirect('sarana/detailIBMK');
    }
    function updateBK()
    {
        $table = "indikator_bk";
        $id = $this->input->post('id');
        $indikator = $this->input->post('indikator');
        $bobot = $this->input->post('bobot');
        $data = array(
            'indikator' => $indikator,
            'bobot' => $bobot
        );
        $where = array(
            'id_indikator' => $id
        );
        $up = $this->m_home->update($table, $data, $where);
        if ($up) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di Hapus.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil Hapus.....
            </div>
            ');
        }

        redirect('sarana/detailIBK');
    }
    function updateKriteria()
    {
        $id = $this->input->post('id_kriteria');
        $nama = $this->input->post('nama');
        $oldindi = $this->input->post('old_indikator');
        $newindi = $this->input->post('newindikator');
        $bobot = $this->input->post('bobot');
        if ($newindi != null) {
            $a = 0;
            foreach ($this->input->post('newindikator') as $i) {
                $newindi[$a] = $i;
                $a++;
            }
            $newindi = implode(', ', $newindi);
        } else {
            $newindi = $oldindi;
        }
        $table = "kriteria";
        $data = array(
            'nama' => $nama,
            'bobot' => $bobot,
            'indikator' => $newindi
        );
        $where = array(
            'id_kriteria' => $id
        );
        $up = $this->m_home->update($table, $data, $where);
        if ($up) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di Hapus.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil Hapus.....
            </div>
            ');
        }

        redirect('sarana/inputKriteria');
    }
    function updateToilet()
    {
        $id = $this->input->post("id_toilet");
        $nama = $this->input->post("nama");
        $table = "toilet";
        $data = array(
            'nama' => $nama,
        );
        $where = array(
            'id_toilet' => $id,
        );
        $up = $this->m_home->update($table, $data, $where);
        if ($up) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di Hapus.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil Hapus.....
            </div>
            ');
        }

        redirect('sarana/detailToilet');
    }
    function delete()
    {
        $id = $this->input->post('id');
        $table = $this->input->post('table');
        switch ($table) {
            case "toilet":
                $where = array('id_toilet' => $id);
                $tujuan = 'sarana/detailToilet';
                break;
            case "indikator_bk":
                $where = array('id_indikator' => $id);
                $tujuan = 'sarana/detailIBK';
                break;
            case "indikator_bmk":
                $where = array('id_indikator' => $id);
                $tujuan = 'sarana/detailIBMK';
                break;
        }
        $d = $this->m_home->delete($table, $where);
        redirect($tujuan);
    }
    function updateBarang()
    {
        $nama = $this->input->post('nama');
        $id_barang = $this->input->post('id_barang');
        $lokasi = $this->input->post('lokasi');
        if (isset($id_barang)) {
            $tabel = "barang";
            $data = array(
                'nama' => $nama
            );
            $where = array(
                'id_barang' => $id_barang
            );
            $this->m_home->update($tabel, $data, $where);
            redirect('sarana/input_subjenis/');
        } else {
            redirect(base_url());
        }
    }
    function hapusDataTabel()
    {
        $table = $this->input->post('table');
        $id = $this->input->post('id');
        $data = array(
            'status' => 'off'
        );
        $where = array();
        switch ($table) {
            case "i_sub_kel_2":
                $where = array('id_sub_kel2' => $id);
                break;
            case "i_sub_kel_1":
                $where = array('id_sub_kel1' => $id);
                break;
            case "i_kelompok":
                $where = array('id_kelompok' => $id);
                break;
            case "i_bidang":
                $where = array('id_bidang' => $id);
                break;
        }

        $up = $this->m_home->update($table, $data, $where);
        if ($up) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di Hapus.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil Hapus.....
            </div>
            ');
        }

        redirect('sarana/master_inven');
    }
    /* ======================= DELETE ==================== */
    function dRegis()
    {
        $id = $this->input->post('id');

        $table = "i_regis_barang";
        $where = array(
            'id_regis' => $id
        );
        $up = $this->m_home->delete($table, $where);
        if ($up) {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Uups</strong> data gagal di Hapus.....
            </div>
            ');
        } else {
            $this->session->set_flashdata('alert', '
            <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Success!</strong> Data berhasil Hapus.....
            </div>
            ');
        }

        //redirect('sarana/daftarBarang');
    }
}
