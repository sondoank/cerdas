<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Contact extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected static $schemaChecked = [];
    
    protected $casts = [
        'custom_data' => 'array',
    ];


    public function __construct()
    {
        parent::__construct();
        $uid = Auth::id();

        if ($uid) {
            $tableName = "zu{$uid}_contacts";
            $this->setTable($tableName);
            $this->setConnection("mysql");

            if (!isset(self::$schemaChecked[$tableName])) {
                self::$schemaChecked[$tableName] = true;
                // Periksa dan buat tabel jika belum ada
                if (!Schema::hasTable($tableName)) {
                    $this->createTable($tableName);
                } else {
                    // Pastikan kolom custom_data ada
                    if (!Schema::hasColumn($tableName, 'custom_data')) {
                        DB::statement("ALTER TABLE {$tableName} ADD COLUMN custom_data JSON NULL AFTER parameter_5");
                    }
                    // Pastikan kolom CRM baru ada
                    if (!Schema::hasColumn($tableName, 'tags')) {
                        DB::statement("ALTER TABLE {$tableName} ADD COLUMN tags VARCHAR(255) NULL AFTER category");
                    }
                    if (!Schema::hasColumn($tableName, 'pipeline_status')) {
                        DB::statement("ALTER TABLE {$tableName} ADD COLUMN pipeline_status VARCHAR(50) DEFAULT 'Lead' AFTER tags");
                    }
                    if (!Schema::hasColumn($tableName, 'source')) {
                        DB::statement("ALTER TABLE {$tableName} ADD COLUMN source VARCHAR(191) NULL AFTER pipeline_status");
                    }
                    if (!Schema::hasColumn($tableName, 'ai_id')) {
                        DB::statement("ALTER TABLE {$tableName} ADD COLUMN ai_id INT NULL AFTER source");
                    }
                    if (!Schema::hasColumn($tableName, 'ai_paused')) {
                        DB::statement("ALTER TABLE {$tableName} ADD COLUMN ai_paused TINYINT(1) DEFAULT 0 AFTER ai_id");
                    }
                }
            }
        }
    }

    public static function init($tb = null)
    {
        $tableName = $tb ?: (Auth::check() ? "zu" . Auth::id() . "_contacts" : null);

        if (!$tableName) {
            return false;
        }

        if (!isset(self::$schemaChecked[$tableName])) {
            self::$schemaChecked[$tableName] = true;
            // Periksa dan buat tabel jika belum ada
            if (!Schema::hasTable($tableName)) {
                self::createTable($tableName);
            } else {
                // Pastikan kolom custom_data ada
                if (!Schema::hasColumn($tableName, 'custom_data')) {
                    DB::statement("ALTER TABLE {$tableName} ADD COLUMN custom_data JSON NULL AFTER parameter_5");
                }
                // Pastikan kolom CRM baru ada
                if (!Schema::hasColumn($tableName, 'tags')) {
                    DB::statement("ALTER TABLE {$tableName} ADD COLUMN tags VARCHAR(255) NULL AFTER category");
                }
                if (!Schema::hasColumn($tableName, 'pipeline_status')) {
                    DB::statement("ALTER TABLE {$tableName} ADD COLUMN pipeline_status VARCHAR(50) DEFAULT 'Lead' AFTER tags");
                }
                if (!Schema::hasColumn($tableName, 'source')) {
                    DB::statement("ALTER TABLE {$tableName} ADD COLUMN source VARCHAR(191) NULL AFTER pipeline_status");
                }
                if (!Schema::hasColumn($tableName, 'ai_id')) {
                    DB::statement("ALTER TABLE {$tableName} ADD COLUMN ai_id INT NULL AFTER source");
                }
                if (!Schema::hasColumn($tableName, 'ai_paused')) {
                    DB::statement("ALTER TABLE {$tableName} ADD COLUMN ai_paused TINYINT(1) DEFAULT 0 AFTER ai_id");
                }
            }
        }

        return true;
    }

    protected static function createTable($tableName)
    {
        // Membuat tabel dengan struktur seperti tabel 'contacts'
        DB::statement("CREATE TABLE IF NOT EXISTS {$tableName} LIKE contacts");
    }

    public static function getActiveRegions($userId)
    {
        $tableName = 'zu' . $userId . '_contacts';
        if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
            $provIds = \Illuminate\Support\Facades\DB::table($tableName)->whereNotNull('provinsi')->where('provinsi', '!=', '')->distinct()->pluck('provinsi');
            $provinsi = \Illuminate\Support\Facades\DB::table('provinsis')->whereIn('id', $provIds)->orWhereIn('name', $provIds)->select('id', 'name')->orderBy('name')->get();
            
            $kabIds = \Illuminate\Support\Facades\DB::table($tableName)->whereNotNull('kabupaten')->where('kabupaten', '!=', '')->distinct()->pluck('kabupaten');
            $kabupaten = \Illuminate\Support\Facades\DB::table('kabupatens')->whereIn('id', $kabIds)->orWhereIn('full_name', $kabIds)->select('id', 'province_id', 'full_name')->orderBy('full_name')->get();
            
            $kecIds = \Illuminate\Support\Facades\DB::table($tableName)->whereNotNull('kecamatan')->where('kecamatan', '!=', '')->distinct()->pluck('kecamatan');
            $kecamatan = \Illuminate\Support\Facades\DB::table('kecamatans')->whereIn('id', $kecIds)->orWhereIn('name', $kecIds)->select('id', 'regency_id', 'name')->orderBy('name')->get();
            
            return compact('provinsi', 'kabupaten', 'kecamatan');
        }
        
        return [
            'provinsi' => collect(),
            'kabupaten' => collect(),
            'kecamatan' => collect()
        ];
    }
}
