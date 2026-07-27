<?php
namespace App\Models\Tahfidz;
use Illuminate\Database\Eloquent\Model;
/** Model TargetCapaian — pengganti tahfidz/TargetCapaianModel.php | Tabel: t_trcapai */
class TargetCapaian extends Model {
    protected $table = 't_trcapai';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['kelas','bulan','id_tahun'];
}
