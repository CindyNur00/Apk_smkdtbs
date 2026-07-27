<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
/**
 * Pengganti: Mod_Menu.php. Menu sidebar berdasarkan hak_akses.
 * Tabel: menu
 */
class Menu extends Model
{
    protected $table = 'menu';
    protected $primaryKey = 'id_menu';
    public $timestamps = false;
    protected $fillable = ["id_menu", "nama_menu", "url", "icon", "id_parent", "urutan", "hak_akses"];
}
