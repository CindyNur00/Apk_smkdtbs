<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BaseModel extends Model
{
    // =========================================================
    // SECTION 1 — GET SEMUA DATA
    // =========================================================

    /**
     * Ambil semua data dari tabel
     * CI3: $this->db->query("SELECT * FROM $tabel")->result()
     */
    public function getAll($tabel)
    {
        return DB::table($tabel)->get();
    }

    /**
     * Ambil semua data dengan paging (LIMIT offset, jumlah)
     * CI3: $this->db->query("SELECT * FROM $tabel LIMIT $limit, $jml")->result()
     */
    public function getAllPaging($tabel, $limit, $jml)
    {
        return DB::table($tabel)->offset($limit)->limit($jml)->get();
    }

    /**
     * Ambil data dengan kondisi raw string
     * CI3: $this->db->query("SELECT * FROM $tabel WHERE $kondisi")->result()
     */
    public function getSpesific($tabel, $kondisi)
    {
        return DB::table($tabel)->whereRaw($kondisi)->get();
    }

    /**
     * Ambil data berdasarkan 1 field = value
     * CI3: $this->db->query("SELECT * FROM $tabel WHERE $kunci='$data'")->result()
     */
    public function getDataByID($tabel, $kunci, $data)
    {
        return DB::table($tabel)->where($kunci, $data)->get();
    }

    /**
     * Hitung jumlah semua baris tabel
     * CI3: $this->db->query("SELECT * FROM $tabel")->num_rows()
     */
    public function getRows($tabel)
    {
        return DB::table($tabel)->count();
    }

    /**
     * Ambil data dengan select, tabel, dan where raw string
     * CI3: $this->db->query("SELECT $select FROM $table $where")->result()
     */
    public function get_data($select, $table, $where)
    {
        return DB::select("SELECT $select FROM $table $where");
    }

    /**
     * Hitung baris dengan select, tabel, dan where raw string
     * CI3: $this->db->query("SELECT $select FROM $table $where")->num_rows()
     */
    public function get_data_rows($select, $table, $where)
    {
        return count(DB::select("SELECT $select FROM $table $where"));
    }

    /**
     * Ambil data sebagai array (bukan object)
     * CI3: $this->db->query("SELECT $select FROM $table $where")->result_array()
     */
    public function get_data_arr($select, $table, $where)
    {
        $results = DB::select("SELECT $select FROM $table $where");
        return collect($results)->map(fn($r) => (array) $r)->toArray();
    }

    /**
     * Ambil data dengan JOIN raw string
     * CI3: $this->db->query("SELECT $select FROM $table $join")->result()
     */
    public function getDataJoin($select, $table, $join)
    {
        return DB::select("SELECT $select FROM $table $join");
    }

    // =========================================================
    // SECTION 2 — SAVE / INSERT
    // =========================================================

    /**
     * Insert 1 baris data
     * CI3: $this->db->insert($table, $data)
     */
    public function save_data($data, $table)
    {
        return DB::table($table)->insert($data);
    }

    /**
     * Insert banyak baris sekaligus (batch)
     * CI3: $this->db->insert_batch($table, $data)
     */
    public function save_batch($data, $table)
    {
        return DB::table($table)->insert($data); // insert() Laravel support array of arrays
    }

    // =========================================================
    // SECTION 3 — UPDATE
    // =========================================================

    /**
     * Update data berdasarkan 1 field = id
     * CI3: $this->db->where($field, $id)->update($table, $data)
     */
    public function update_data($id, $field, $data, $table)
    {
        return DB::table($table)->where($field, $id)->update($data);
    }

    /**
     * Update data tanpa kondisi (update semua baris)
     * CI3: $this->db->update($table, $data)
     */
    public function update_noid($data, $table)
    {
        return DB::table($table)->update($data);
    }

    /**
     * Update batch berdasarkan field kunci
     * CI3: $this->db->update_batch($table, $data, $field)
     * Catatan: Laravel tidak punya update_batch native, loop manual
     */
    public function update_batch($data, $table, $field)
    {
        foreach ($data as $row) {
            $row = (array) $row;
            $keyValue = $row[$field];
            unset($row[$field]);
            DB::table($table)->where($field, $keyValue)->update($row);
        }
        return true;
    }

    /**
     * Update data dengan array kondisi (lebih dari 1 kondisi)
     * CI3: $this->db->where($array)->update($table, $data)
     */
    public function update_data2($array, $data, $table)
    {
        return DB::table($table)->where($array)->update($data);
    }

    // =========================================================
    // SECTION 4 — DELETE
    // =========================================================

    /**
     * Hapus data berdasarkan 1 field = id
     * CI3: $this->db->where($field, $id)->delete($table)
     */
    public function delete_data($id, $field, $table)
    {
        return DB::table($table)->where($field, $id)->delete();
    }

    /**
     * Hapus data berdasarkan array kondisi
     * CI3: $this->db->where($data)->delete($table)
     */
    public function delete_dataarray($data, $table)
    {
        return DB::table($table)->where($data)->delete();
    }

    // =========================================================
    // SECTION 5 — GET DENGAN ORDER
    // =========================================================

    /**
     * Ambil data dengan order
     * CI3: $this->db->select()->from()->order_by()->get()->result()
     */
    public function getTabelOrder($select, $tabel, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)->selectRaw($select)->orderBy($fieldorder, $jenis_orderby)->get();
    }

    /**
     * Sama dengan getTabelOrder (alias)
     */
    public function tambahData($select, $tabel, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)->selectRaw($select)->orderBy($fieldorder, $jenis_orderby)->get();
    }

    // =========================================================
    // SECTION 6 — GET DENGAN WHERE
    // =========================================================

    /**
     * Ambil data dengan 1 kondisi where (field, value)
     */
    public function getwhere($select, $tabel, $fieldwhere, $idwhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($fieldwhere, $idwhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    /**
     * Ambil data dengan array kondisi where
     */
    public function getTabelwhere($select, $tabel, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    /**
     * Ambil data dengan array where + alias getTabelAOrWhere
     */
    public function getTabelAOrWhere($select, $tabel, $arrayor, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($arrayor)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    /**
     * Ambil data dengan array where + raw or where string
     * CI3: $this->db->where($arraywhere)->where($orwhere, NULL, FALSE)
     */
    public function getTabelwhereOr($select, $tabel, $arraywhere, $orwhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($arraywhere)
            ->whereRaw($orwhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    /**
     * Ambil data dengan or_where array
     */
    public function getTabelOr($select, $tabel, $orwhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where(function ($query) use ($orwhere) {
                foreach ($orwhere as $field => $value) {
                    $query->orWhere($field, $value);
                }
            })
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    /**
     * Ambil data dengan or_where raw string
     */
    public function getTabelOrWhere($select, $tabel, $orwhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->whereRaw($orwhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    /**
     * Ambil data dengan where + limit
     */
    public function getTabelwhereLimit($select, $tabel, $arraywhere, $limit, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->limit($limit)
            ->get();
    }

    /**
     * Hitung baris dengan where + limit
     */
    public function getRowswhereLimit($select, $tabel, $arraywhere, $limit, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->limit($limit)
            ->count();
    }

    // =========================================================
    // SECTION 7 — GET DENGAN WHERE + COUNT (ROWS)
    // =========================================================

    public function getRowsWhere($select, $tabel, $fieldwhere, $idwhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($fieldwhere, $idwhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->count();
    }

    public function getRowsAWhere($select, $tabel, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->count();
    }

    public function getDataByIDQ($tabel, $kunci, $data)
    {
        return DB::table($tabel)->where($kunci, $data)->count();
    }

    // =========================================================
    // SECTION 8 — GET DENGAN GROUP BY
    // =========================================================

    public function getTabelGroup($select, $tabel, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($arraywhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getTabelGrouplimit($select, $tabel, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby, $limit)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($arraywhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->limit($limit)
            ->get();
    }

    // getTabelGroup1 sama persis dengan getTabelGroup, dijadikan alias
    public function getTabelGroup1($select, $tabel, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return $this->getTabelGroup($select, $tabel, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby);
    }

    public function getTableGroup($select, $tabel, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getRowsGroup($select, $tabel, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get()
            ->count();
    }

    public function getwhereGroup($select, $tabel, $fieldwhere, $idwhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($fieldwhere, $idwhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getAwhereGroup($select, $tabel, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($arraywhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getAwhereGroupRows($select, $tabel, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->where($arraywhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get()
            ->count();
    }

    public function getTabelGroup1x($select, $tabel, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return $this->getTabelGroup($select, $tabel, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby);
    }

    // =========================================================
    // SECTION 9 — GET DENGAN JOIN 1 TABEL
    // =========================================================

    public function getEmployees($select, $table, $tablejoin, $id)
    {
        return DB::table($table)
            ->selectRaw($select)
            ->join($tablejoin, DB::raw($id))
            ->get();
    }

    public function getJoin1($select, $tabel, $tabeljoin, $idjoin, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin, DB::raw($idjoin))
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin1w($select, $tabel, $tabeljoin1, $idjoin1, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin1where($select, $tabel, $tabeljoin, $idjoin, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin, DB::raw($idjoin))
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin1whereOr($select, $tabel, $tabeljoin, $idjoin, $arraywhere, $orwhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin, DB::raw($idjoin))
            ->where($arraywhere)
            ->whereRaw($orwhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin1Group($select, $tabel, $tabeljoin, $idjoin, $groupfield, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin, DB::raw($idjoin))
            ->groupBy($groupfield)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin1whereGroup($select, $tabel, $tabeljoin, $idjoin, $arraywhere, $groupfield, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin, DB::raw($idjoin))
            ->where($arraywhere)
            ->groupBy($groupfield)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin1whereLimit($select, $tabel, $tabeljoin1, $idjoin1, $arraywhere, $forder, $jenis_orderby, $limit)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->where($arraywhere)
            ->orderBy($forder, $jenis_orderby)
            ->limit($limit)
            ->get();
    }

    public function getJoin1WGroupOrd($select, $tabel, $tabeljoin1, $idjoin1, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->where($arraywhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getGroupJoin1Where($select, $tabel, $tabeljoin1, $idjoin1, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->where($arraywhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    // =========================================================
    // SECTION 10 — ROWS DENGAN JOIN 1 TABEL
    // =========================================================

    public function getRowsJoin1Where($select, $tabel, $tabeljoin1, $idjoin1, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->count();
    }

    public function getRowsGroupJoin1Where($select, $tabel, $tabeljoin1, $idjoin1, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->where($arraywhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get()
            ->count();
    }

    public function getRowsJoin1WhereGroup($select, $tabel, $tabeljoin1, $idjoin1, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->where($arraywhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get()
            ->count();
    }

    // =========================================================
    // SECTION 11 — GET DENGAN JOIN 2 TABEL
    // =========================================================

    public function getJoin2($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin2where($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $fieldwhere, $idwhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->where($fieldwhere, $idwhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin2whereIn($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $fieldwhere, $idwhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->whereIn($fieldwhere, $idwhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin2whereLimit($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $fieldwhere, $idwhere, $fieldorder, $jenis_orderby, $limit)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->where($fieldwhere, $idwhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->limit($limit)
            ->get();
    }

    public function getJoin2Awhere($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin2AwhereGroup($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $arraywhere, $groupfield, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->where($arraywhere)
            ->groupBy($groupfield)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getRowsJoin2Where($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->count();
    }

    public function getRowsJoin2WhereGroup($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->where($arraywhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get()
            ->count();
    }

    // =========================================================
    // SECTION 12 — GET DENGAN JOIN 3 TABEL
    // =========================================================

    public function getJoin3($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $tabeljoin3, $idjoin3, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->join($tabeljoin3, DB::raw($idjoin3))
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin3where($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $tabeljoin3, $idjoin3, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->join($tabeljoin3, DB::raw($idjoin3))
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin3whereRows($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $tabeljoin3, $idjoin3, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->join($tabeljoin3, DB::raw($idjoin3))
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->count();
    }

    public function getJoin3AwhereGroup($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $tabeljoin3, $idjoin3, $arraywhere, $groupfield, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->join($tabeljoin3, DB::raw($idjoin3))
            ->where($arraywhere)
            ->groupBy($groupfield)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin3where2($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $tabeljoin3, $idjoin3, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return $this->getJoin3where($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $tabeljoin3, $idjoin3, $arraywhere, $fieldorder, $jenis_orderby);
    }

    // =========================================================
    // SECTION 13 — GET DENGAN JOIN 4 TABEL
    // =========================================================

    public function getJoin4where($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $tabeljoin3, $idjoin3, $tabeljoin4, $idjoin4, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->join($tabeljoin3, DB::raw($idjoin3))
            ->join($tabeljoin4, DB::raw($idjoin4))
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    public function getJoin4whereGroup($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $tabeljoin3, $idjoin3, $tabeljoin4, $idjoin4, $arraywhere, $fieldgroup, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->join($tabeljoin3, DB::raw($idjoin3))
            ->join($tabeljoin4, DB::raw($idjoin4))
            ->where($arraywhere)
            ->groupBy($fieldgroup)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    // =========================================================
    // SECTION 14 — GET DENGAN JOIN 5 TABEL
    // =========================================================

    public function getJoin5where($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $tabeljoin3, $idjoin3, $tabeljoin4, $idjoin4, $tabeljoin5, $idjoin5, $arraywhere, $fieldorder, $jenis_orderby)
    {
        return DB::table($tabel)
            ->selectRaw($select)
            ->join($tabeljoin1, DB::raw($idjoin1))
            ->join($tabeljoin2, DB::raw($idjoin2))
            ->join($tabeljoin3, DB::raw($idjoin3))
            ->join($tabeljoin4, DB::raw($idjoin4))
            ->join($tabeljoin5, DB::raw($idjoin5))
            ->where($arraywhere)
            ->orderBy($fieldorder, $jenis_orderby)
            ->get();
    }

    // =========================================================
    // SECTION 15 — NOMOR URUT OTOMATIS
    // =========================================================

    /**
     * Generate nomor urut 4 digit dari jumlah baris tabel
     * CI3: $this->m_models->getRows($tabel) → diubah jadi $this->getRows()
     */
    public function no_urut($tabel)
    {
        $jml_urut = $this->getRows($tabel);
        $jno = $jml_urut + 1;

        return str_pad($jno, 4, '0', STR_PAD_LEFT);
    }

    public function no_urutGroup($tabel, $fieldgroup, $fieldorder)
    {
        $jml_urut = $this->getRowsGroup('*', $tabel, $fieldgroup, $fieldorder, 'asc');
        $jno = $jml_urut + 1;

        return str_pad($jno, 4, '0', STR_PAD_LEFT);
    }

    // =========================================================
    // SECTION 16 — NOMOR OTOMATIS (LAMPIRAN / SURAT)
    // =========================================================

    /**
     * Generate kode SK otomatis (SK0001, SK0002, ...)
     */
    public function id_oto_lampiran()
    {
        $data = DB::table('osis_lampiran_sk')
            ->selectRaw('RIGHT(kode_sk, 3) as kode')
            ->orderBy('kode_sk', 'desc')
            ->limit(1)
            ->first();

        $kode = $data ? intval($data->kode) + 1 : 1;

        return 'SK' . str_pad($kode, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate nomor surat peringatan otomatis
     * Format: SP/bulan/tahun/SMKDT/0001
     */
    public function getnosurat()
    {
        $data = DB::table('surat_peringatan')
            ->selectRaw('RIGHT(no_surat, 3) as kode')
            ->orderBy('no_surat', 'desc')
            ->limit(1)
            ->first();

        $kode  = $data ? intval($data->kode) + 1 : 1;
        $idmax = str_pad($kode, 4, '0', STR_PAD_LEFT);
        $tahun = substr(date('Y'), 2, 2);
        $bulan = date('m');

        return "SP/{$bulan}/{$tahun}/SMKDT/{$idmax}";
    }

    // =========================================================
    // SECTION 17 — HOLD KAMAR (RAW UPDATE)
    // =========================================================

    /**
     * Update status kamar menjadi 'hold'
     * CI3 pakai DB::select() untuk UPDATE — sudah dibenarkan ke DB::update()
     */
    public function holdKamar($where_kamar, $id_tahun)
    {
        return DB::update(
            "UPDATE b_kamar_santri SET status='hold' WHERE ($where_kamar) AND status='in' AND id_tahun=?",
            [$id_tahun]
        );
    }

    // =========================================================
    // SECTION 18 — GET SESSION DATA PENGGUNA
    // =========================================================

    /**
     * Ambil data sesi pengguna (pegawai atau siswa)
     * CI3: $this->m_models->getSession($nrp, $cari)
     */
    public function getSession($nrp, $cari)
    {
        $nilai = null;

        // Cek apakah NRP adalah pegawai aktif
        $pegawai = DB::table('pegawai')
            ->where('nrp', $nrp)
            ->where('status_aktf', 'Aktif')
            ->first();

        if ($pegawai) {
            $jabatan = DB::table('jabatan')->where('id_jabatan', $pegawai->id_jabatan)->first();
            $sekolah = DB::table('sekolah')->where('id_sekolah', $pegawai->id_sekolah)->first();

            switch ($cari) {
                case 'nama_pegawai': $nilai = $pegawai->nama;          break;
                case 'id_sekolah':   $nilai = $pegawai->id_sekolah;    break;
                case 'id_jabatan':   $nilai = $pegawai->id_jabatan;    break;
                case 'id_sekolah2':  $nilai = $pegawai->id_sekolah2;   break;
                case 'id_jabatan2':  $nilai = $pegawai->id_jabatan2;   break;
                case 'nama_jabatan': $nilai = $jabatan?->nama_jabatan; break;
                case 'nama_sekolah': $nilai = $sekolah?->nama;         break;
                case 'jenjang':      $nilai = $sekolah?->id_jenjang;   break;
            }
        } else {
            // Fallback: cek sebagai siswa SMA aktif
            $siswa = DB::table('siswa_sma')
                ->where('id_siswa', $nrp)
                ->where('status_aktif', 'Aktif')
                ->first();

            if ($siswa) {
                $sekolah = DB::table('sekolah')->where('id_sekolah', $siswa->id_sekolah)->first();

                switch ($cari) {
                    case 'nama_pegawai': $nilai = $siswa->nama_lengkap; break;
                    case 'id_sekolah':   $nilai = $siswa->id_sekolah;   break;
                    case 'id_jabatan':   $nilai = '26';                  break;
                    case 'nama_jabatan': $nilai = 'Siswa';               break;
                    case 'nama_sekolah': $nilai = $sekolah?->nama;      break;
                    case 'jenjang':      $nilai = $sekolah?->id_jenjang;break;
                }
            }
        }

        return $nilai;
    }

    // =========================================================
    // SECTION 19 — CEK ALUR APPROVAL
    // =========================================================

    public function cekAlurApp($hak_akses, $keterangan)
    {
        if ($hak_akses == 1) return 'approve1';

        for ($i = 1; $i <= 5; $i++) {
            $arr = ['pengajuan' => $keterangan, "approve{$i}" => $hak_akses];
            $jml = $this->getRowsJoin1Where('*', 'approval_pengajuan', 'approval_alur', 'approval_alur.id_app=approval_pengajuan.id_app', $arr, 'approval_alur.id_app', 'asc');
            if ($jml != 0) return "approve{$i}";
        }

        return null;
    }

    public function alurApp($hak_akses, $keterangan, $id_sekolah)
    {
        if ($hak_akses == 1) return 'approve1';

        for ($i = 1; $i <= 5; $i++) {
            $arr = ['pengajuan' => $keterangan, "approve{$i}" => $hak_akses, 'id_sekolah' => $id_sekolah];
            $jml = $this->getRowsJoin1Where('*', 'approval_pengajuan', 'approval_alur', 'approval_alur.id_app=approval_pengajuan.id_app', $arr, 'approval_alur.id_app', 'asc');
            if ($jml != 0) return "approve{$i}";
        }

        return null;
    }

    public function cekAlurAppNext($hak_akses, $keterangan, $alurapp, $id_sekolah)
    {
        $app = substr($alurapp, 7);
        $n   = $app + 1;
        $ap  = "Approve{$n}";

        $arr = [
            'pengajuan'  => $keterangan,
            $alurapp     => $hak_akses,
            'id_sekolah' => $id_sekolah,
        ];

        return DB::table('approval_pengajuan')
            ->join('approval_alur', 'approval_alur.id_app', '=', 'approval_pengajuan.id_app')
            ->where($arr)
            ->where($ap, '!=', '0')
            ->orderBy('approval_alur.id_app', 'asc')
            ->count();
    }

    // =========================================================
    // SECTION 20 — HELPER TABEL SISWA
    // =========================================================

    /**
     * Ambil nama tabel siswa berdasarkan jenjang sekolah
     * Contoh hasil: "siswa_sma", "siswa_smk", dll
     */
    public function getTabelSiswa($id_sekolah, $tabel)
    {
        $sekolah = DB::table('sekolah')->where('id_sekolah', $id_sekolah)->first();
        if (!$sekolah) return $tabel;

        $jenjang = DB::table('jenjang_pendidikan')->where('id_jenjang', $sekolah->id_jenjang)->first();
        if (!$jenjang) return $tabel;

        return $tabel . '_' . strtolower($jenjang->nama_jenjang);
    }

    // =========================================================
    // SECTION 21 — SALDO JURNAL & LABA RUGI
    // =========================================================

    public function saldo_jurnal($akun, $id_tahun, $id_sekolah, $bulan)
    {
        $akunData = DB::table('akun')
            ->join('rules_akun', 'rules_akun.id_akun', '=', 'akun.id_akun')
            ->selectRaw('akun.*, rules_akun.debet, rules_akun.kredit, rules_akun.normal')
            ->where('akun.id_akun', $akun)
            ->first();

        if (!$akunData) return 0;

        $jurnal = DB::table('jurnal')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->where('approve1', 'Approve')
            ->where('approve2', 'Approve')
            ->where('approve3', 'Approve')
            ->where('tgl', 'like', "%{$bulan}%")
            ->where(function ($q) use ($akun) {
                $q->where('akun1', $akun)->orWhere('akun2', $akun);
            })
            ->orderBy('tgl', 'asc')
            ->get();

        $jml_pndpt = 0;
        $Tawal     = 0;

        foreach ($jurnal as $p) {
            if ($akunData->id_akun == $p->akun1) {
                $debet  = $p->debet1;
                $kredit = $p->kredit1;
            } else {
                $debet  = $p->debet2;
                $kredit = $p->kredit2;
            }

            if ($akunData->debet == '+' && $akunData->kredit == '-') {
                $awal = ($Tawal + $debet) - $kredit;
            } elseif ($akunData->debet == '-' && $akunData->kredit == '+') {
                $awal = ($Tawal - $debet) + $kredit;
            } else {
                $awal = 0;
            }

            $jml_pndpt += $awal;
        }

        return $jml_pndpt;
    }

    public function labarugi($tahun, $id_jenjang_prs)
    {
        if (empty($tahun)) return 0;

        $jml_pndpt = 0;
        $jml_beban = 0;

        // Pendapatan
        $akunPendapatan = DB::table('akun')->where('id_akun', 'like', '4.1.1%')->orderBy('id_akun')->get();
        foreach ($akunPendapatan as $ak) {
            $jml_pndpt += $this->saldo_jurnal($ak->id_akun, $tahun, 'PRS', $id_jenjang_prs);
        }

        // Beban
        $akunBeban = DB::table('akun')->where('id_akun', 'like', '5.1%')->orderBy('id_akun')->get();
        foreach ($akunBeban as $ak) {
            $jml_beban += $this->saldo_jurnal($ak->id_akun, $tahun, 'PRS', $id_jenjang_prs);
        }

        return $jml_pndpt - $jml_beban;
    }

    // =========================================================
    // SECTION 22 — NOMOR TRANSAKSI JURNAL
    // =========================================================

    public function notransaksi_jurnal($id_sekolah, $ket)
    {
        $sekolah     = DB::table('sekolah')->where('id_sekolah', $id_sekolah)->where('status_aktif', 'on')->first();
        $kode_jurnal = $sekolah?->kode_jurnal ?? '';

        $comp = match ($ket) {
            'debet'  => 'KM',
            'kredit' => 'KK',
            default  => $kode_jurnal,
        };

        $last = DB::table('jurnal')
            ->where('no_transaksi', 'like', $comp . '%')
            ->orderBy('no_transaksi', 'desc')
            ->limit(1)
            ->first();

        $todayn = date('Y-m-d');
        $tahunn = substr($todayn, 2, 2);
        $blnn   = substr($todayn, 5, 2);

        if ($last) {
            $no_trans_terakhir = substr($last->no_transaksi, 9, 5);
            $mtrans_b4         = substr($last->no_transaksi, 6, 2);
            $ytrans_b4         = substr($last->no_transaksi, 3, 2);

            if ($tahunn > $ytrans_b4 || ($tahunn == $ytrans_b4 && $blnn > $mtrans_b4)) {
                $no_trans_terakhir1 = 1;
            } else {
                $no_trans_terakhir1 = $no_trans_terakhir + 1;
            }
        } else {
            $no_trans_terakhir1 = 1;
        }

        $notrans_t1 = str_pad($no_trans_terakhir1, 5, '0', STR_PAD_LEFT);

        return "{$comp}/{$tahunn}/{$blnn}/{$notrans_t1}";
    }
}
