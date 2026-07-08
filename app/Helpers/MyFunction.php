<?php

namespace App\Helpers;

use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\MasterHitungan;
use App\Models\Provinsi;
use DateTime;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MyFunction
{

    public static function ReplaceArray($array, $string)
    {
        // dd($array, $string);
        // cek jika ada variable [usia] maka hitung usia dari tanggal_lahir
        if (strpos($string, '[usia]') !== false && isset($array['tgl_lahir'])) {
            $string = str_replace('[usia]', date('Y') - date('Y', strtotime($array['tgl_lahir'])), $string);
        }
        // replace [key] with value
        foreach ($array as $key => $value) {
            // dd($key, $value);
            if (!is_string($value)) {
                if ($value instanceof \DateTimeInterface) {
                    // Format sesuai kebutuhan, contoh:
                    $value = $value->format('d-m-Y');
                    // dd($value);
                } elseif (is_numeric($value)) {
                    // Jika numeric (serial number Excel) → konversi ke tanggal
                    try {
                        $date = Date::excelToDateTimeObject($value);
                        $value = $date->format('d-m-Y');
                        // dd($value, 'val');
                    } catch (\Exception $e) {
                        // fallback kalau ternyata bukan tanggal serial
                        $value = (string) $value;
                    }
                } else {
                    // Fallback convert jadi string
                    if (is_array($value) || is_object($value)) {
                        $value = json_encode($value);
                    } else {
                        $value = (string) $value;
                    }
                    // dd($value);
                }
            } else {
                // Jika string format dd/mm/yyyy → convert ke d-m-Y
                $date = \DateTime::createFromFormat('d/m/Y', $value);
                // dd($date, 'lu');
                if ($date !== false) {
                    $value = $date->format('d-m-Y');
                }
            }

            $string = str_ireplace(['[' . $key . ']', '{' . $key . '}'], $value, $string);
            
            // Khusus untuk 'name', dukung juga 'nama'
            if (strtolower($key) === 'name') {
                $string = str_ireplace(['[nama]', '{nama}'], $value, $string);
            }
        }
        return $string;
    }

    public static function phone_format($phone)
    {
        $isLid = is_string($phone) && str_ends_with($phone, '@lid');
        
        // Jadikan string dan hapus karakter selain angka (seperti spasi, +, -, dll)
        $phone = preg_replace('/\D/', '', (string) $phone);

        if ($isLid) {
            return $phone . '@lid';
        }

        if (strlen($phone) >= 2) {
            if (substr($phone, 0, 2) === '08') {
                // Ganti "08" dengan "628"
                return '628' . substr($phone, 2);
            } elseif (substr($phone, 0, 1) === '8') {
                // Jika dimulai dengan "8" (biasanya dari Excel yang menghilangkan 0 di depan)
                return '62' . $phone;
            }
        }

        // Kembalikan nomor aslinya jika format lain
        return $phone;
    }

    public static function salam($text)
    {
        $b = time();
        $hour = (int) date("G", $b);
        $hasil = "";
        if ($hour >= 0 && $hour < 10) {
            $hasil = "Selamat Pagi";
        } elseif ($hour >= 10 && $hour < 15) {
            $hasil = "Selamat Siang";
        } elseif ($hour >= 15 && $hour <= 17) {
            $hasil = "Selamat Sore";
        } else {
            $hasil = "Selamat Malam";
        }

        $repl = [
            'salam' => ucwords($hasil),
        ];
        $text = str_replace(array_keys($repl), array_values($repl), $text);
        return $text;
    }

    public static function helper_schedule($tb, $row)
    {
        if (strncmp($row->target, '["', strlen('["')) === 0) {
            $contacts = DB::table($tb)->select("*");
            $data = json_decode($row->target);

            // $contacts->where(function ($query) use ($data) {
            //     $ii = 1;
            //     foreach ($data as $cat) {
            //         if($cat !== 'all'){
            //             if ($ii == 1) {
            //                 $query->where('category', $cat);
            //             } else {
            //                 // $query->where('category', " ".$cat);
            //                 $query->orWhere('category', $cat);
            //             }
            //             $ii++;
            //         }
            //     }
            // });

            if ($data !== ["all_categori"]) {
                $dataWhere = [];
                foreach ($data as $d) {
                    $dataWhere[] = [$d];
                    $dataWhere[] = [" " . $d];
                }
                $contacts->whereIn('category', $dataWhere);
            }

            // echo json_encode($data);

            // if ($row->agama !== 'all') {
            //     if ($row->agama !== null) {
            //         $contacts = $contacts->where('agama', $row->agama);
            //     }
            // }
            // if ($row->jenis_kelamin !== 'all') {
            //     if ($row->jenis_kelamin !== null) {
            //         $contacts = $contacts->where('jenis_kelamin', $row->jenis_kelamin);
            //     }
            // }
            if ($row->type == 'Ulang Tahun') {
                $contacts = $contacts->where('tgl_lahir', 'LIKE', '%' . date('m-d'));
            }
            $contacts = $contacts->get();
            return $contacts;
        } else {
            $sqlcont = "select * from " . $tb . " where 1=1";
            if ($row->target !== 'all_categori') {
                if ($row->target !== null) {
                    $sqlcont .= " and category='" . str_replace("'", "\'", $row->target) . "'";
                }
            }
            // if ($row->agama !== 'all') {
            //     if ($row->agama !== null) {
            //         $sqlcont .= " and agama='" . $row->agama . "'";
            //     }
            // }
            // if ($row->jenis_kelamin !== 'all') {
            //     if ($row->jenis_kelamin !== null) {
            //         $sqlcont .= " and jenis_kelamin='" . $row->jenis_kelamin . "'";
            //     }
            // }
            if ($row->type == 'Ulang Tahun') {
                $sqlcont .= " and tgl_lahir LIKE '%" . date('m-d') . "'";
            }
            $contacts = DB::select($sqlcont);
            return $contacts;
        }
    }

    public static function tbAntrian($user, $model = true)
    {
        $antrian = "zu" . $user->id . "_antrians";
        if ($model == true) {
            return DB::table($antrian);
        } else {
            return $antrian;
        }
    }

    public static function replace_daerah($message, $contact)
    {
        if (preg_match('/\[kota\]/', $message)) {
            if (!empty($contact->kabupaten)) {
                $kabupaten = Kabupaten::find($contact->kabupaten);
                // Log::info(['kab', $kabupaten]);

                if ($kabupaten) {
                    $message = str_replace('[kota]', $kabupaten->name, $message);
                } else {
                    $message = str_replace('[kota]', '-', $message);
                }
            } else {
                $message = str_replace('[kota]', '-', $message);
            }
        }
        if (preg_match('/\[kabupaten\]/', $message)) {
            if (!empty($contact->kabupaten)) {
                $kabupaten = Kabupaten::find($contact->kabupaten);
                // Log::info(['kab', $kabupaten]);

                if ($kabupaten) {
                    $message = str_replace('[kabupaten]', $kabupaten->name, $message);
                } else {
                    $message = str_replace('[kabupaten]', '-', $message);
                }
            } else {
                $message = str_replace('[kabupaten]', '-', $message);
            }
        }

        if (preg_match('/\[provinsi\]/', $message)) {
            if (!empty($contact->provinsi)) {
                $provinsi = Provinsi::find($contact->provinsi);
                // Log::info(['prov', $provinsi->name]);
                // dd($provinsi);
                if ($provinsi) {
                    $message = str_replace('[provinsi]', $provinsi->name, $message); // <- FIXED
                } else {
                    $message = str_replace('[provinsi]', '-', $message); // <- FIXED
                }
            } else {
                $message = str_replace('[provinsi]', '-', $message); // <- FIXED
            }
        }

        if (preg_match('/\[kecamatan\]/', $message)) {
            if (!empty($contact->kecamatan)) {
                $kecamatan = Kecamatan::find($contact->kecamatan);
                // Log::info(['kec', $kecamatan->name]);
                if ($kecamatan) {
                    $message = str_replace('[kecamatan]', $kecamatan->name, $message); // <- FIXED
                } else {
                    $message = str_replace('[kecamatan]', '-', $message); // <- FIXED
                }
            } else {
                $message = str_replace('[kecamatan]', '-', $message); // <- FIXED
            }
        }


        return $message;
    }


    public static function gantiSalamWaktu($message = '', $waktu = null)
    {
        // Ambil jam dari waktu atau sekarang
        $jam = $waktu ? date('H', strtotime($waktu)) : date('H');

        // Tentukan salam sesuai waktu
        if ($jam >= 4 && $jam < 10) {
            $salamBaru = 'Selamat Pagi';
        } elseif ($jam >= 10 && $jam < 15) {
            $salamBaru = 'Selamat Siang';
        } elseif ($jam >= 15 && $jam < 18) {
            $salamBaru = 'Selamat Sore';
        } else {
            $salamBaru = 'Selamat Malam';
        }

        // Kalau tidak ada message, cukup return salam saja
        if (empty($message)) {
            return $salamBaru;
        }

        // Replace salam dalam message
        $salamLama = [
            'Selamat Pagi',
            'Selamat Siang',
            'Selamat Sore',
            'Selamat Malam',
        ];

        return str_ireplace($salamLama, $salamBaru, $message);
    }

    public static function spintax(string $text): string
    {
        return preg_replace_callback('/\{([^}]+)\}/', function ($matches) {
            $options = explode('|', $matches[1]);
            return $options[array_rand($options)];
        }, $text);
    }

    // public static function artisan_path()
    // {
    //     return base_path('artisan');
    // }

    public static  function ToPhone($nomor)
    {
        try {
            if (is_string($nomor) && str_ends_with($nomor, '@lid')) {
                return $nomor;
            }
            $n = explode(':', $nomor);
            return preg_replace('/\D/', '', $n[0]);
        } catch (\Throwable $th) {
            return $nomor;
        }
    }
}
