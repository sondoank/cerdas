<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Antrian extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected static $schemaChecked = [];

    protected $attributes = [
        'status' => '0',
    ];


    public function __construct()
    {
        parent::__construct();
        $uid = Auth::id();

        if ($uid) {
            $tableName = "zu{$uid}_antrians";
            $this->setTable($tableName);
            $this->setConnection("mysql");

            if (!isset(self::$schemaChecked[$tableName])) {
                self::$schemaChecked[$tableName] = true;
                // Periksa dan buat tabel jika belum ada
                if (!Schema::hasTable($tableName)) {
                    $this->createTable($tableName);
                }
            }
        }
    }

    public static function init($tb = null)
    {
        $tableName = $tb ?: (Auth::check() ? "zu" . Auth::id() . "_antrians" : null);

        if (!$tableName) {
            return false;
        }

        if (!isset(self::$schemaChecked[$tableName])) {
            self::$schemaChecked[$tableName] = true;
            // Periksa dan buat tabel jika belum ada
            if (!Schema::hasTable($tableName)) {
                self::createTable($tableName);
            }
        }

        return true;
    }

    protected static function createTable($tableName)
    {
        // Membuat tabel dengan struktur seperti tabel 'contacts'
        DB::statement("CREATE TABLE IF NOT EXISTS {$tableName} LIKE antrians");
    }

    public function setDynamicTable($userId)
    {
        $this->setTable("zu{$userId}_antrians");
    }
}
