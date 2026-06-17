<?php

namespace App\Models;

use CodeIgniter\Model;

class M_Peminjaman extends Model
{
    protected $table          = 'tbl_peminjaman';
    protected $tableTmp       = 'tbl_temp_peminjaman';
    protected $tableDetail    = 'tbl_detail_peminjaman';
    protected $primaryKey     = 'no_peminjaman';

    // -------------------------------------------------------------------------
    // READ DATA
    // -------------------------------------------------------------------------

    public function getDataPeminjaman($where = false)
    {
        $builder = $this->db->table($this->table);
        $builder->select('*');
        if ($where) $builder->where($where);
        return $builder->orderBy('no_peminjaman', 'DESC')->get();
    }

    public function getDataPeminjamanJoin($where = false)
    {
        $builder = $this->db->table($this->table);
        $builder->select('tbl_peminjaman.*, tbl_anggota.nama_anggota, tbl_admin.nama_admin');
        $builder->join('tbl_anggota', 'tbl_anggota.id_anggota = tbl_peminjaman.id_anggota', 'LEFT');
        $builder->join('tbl_admin', 'tbl_admin.id_admin = tbl_peminjaman.id_admin', 'LEFT');
        
        if ($where) $builder->where($where);
        
        return $builder->orderBy('tbl_peminjaman.no_peminjaman', 'DESC')->get();
    }

    public function getDataTemp($where = false)
    {
        $builder = $this->db->table($this->tableTmp);
        if ($where) $builder->where($where);
        return $builder->get();
    }

    public function getDataTempJoin($where = false)
    {
        $builder = $this->db->table($this->tableTmp);
        $builder->join('tbl_buku', 'tbl_buku.id_buku = tbl_temp_peminjaman.id_buku', 'LEFT');
        if ($where) $builder->where($where);
        return $builder->get();
    }

    // -------------------------------------------------------------------------
    // WRITE DATA
    // -------------------------------------------------------------------------

    public function saveDataPeminjaman($data)
    {
        return $this->db->table($this->table)->insert($data);
    }

    public function saveDataTemp($data)
    {
        return $this->db->table($this->tableTmp)->insert($data);
    }

    public function saveDataDetail($data)
    {
        return $this->db->table($this->tableDetail)->insert($data);
    }

    // -------------------------------------------------------------------------
    // UPDATE & DELETE
    // -------------------------------------------------------------------------

    public function updateDataPeminjaman($data, $where)
    {
        return $this->db->table($this->table)->update($data, $where);
    }

    public function updateDataDetail($data, $where)
    {
        return $this->db->table($this->tableDetail)->update($data, $where);
    }

    public function hapusDataTemp($where)
    {
        return $this->db->table($this->tableTmp)->delete($where);
    }
    
    public function getDataDetailPeminjaman($where = false)
    {
        if ($where === false) {
            $builder = $this->db->table($this->tableDetail);
            $builder->select('*');
            return $builder->get();
        } else {
            $builder = $this->db->table($this->tableDetail);
            $builder->select('*');
            $builder->where($where);
            return $builder->get();
        }
    }

    public function getDataDetailPeminjamanJoin($where = false)
    {
        if ($where === false) {
            $builder = $this->db->table($this->tableDetail);
            $builder->select('*');
            $builder->join('tbl_buku', 'tbl_buku.id_buku = tbl_detail_peminjaman.id_buku', 'LEFT');
            return $builder->get();
        } else {
            $builder = $this->db->table($this->tableDetail);
            $builder->select('*');
            $builder->where($where);
            $builder->join('tbl_buku', 'tbl_buku.id_buku = tbl_detail_peminjaman.id_buku', 'LEFT');
            return $builder->get();
        }
    }
}
