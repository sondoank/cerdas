<?php

namespace App\Jobs;

use App\Helpers\MyFunction;
use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Rap2hpoutre\FastExcel\FastExcel;
use Symfony\Component\Process\Process;

class TestJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    protected $filePath;
    protected $filename;
    // protected $data;

    public function __construct(string $filePath, string $filename)
    {
        $this->filePath = $filePath;
        $this->filename = $filename;

        // $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (preg_match('/^uid(\d+)__/', $this->filename, $matches)) {
            $userId = $matches[1];
        } else {
            Log::error("Gagal parsing userId dari filename: " . $this->filename);
            return;
        }

        $collection = (new FastExcel())->import(storage_path('app/public/' .  $this->filePath));


        $tableName = 'zu' . $userId . '_contacts';

        foreach ($collection  as $row) {

            $rowLower = array_change_key_case($row, CASE_LOWER);

            $valPhone = $rowLower['phone'] ?? $rowLower['nomor'] ?? $rowLower['nomer'] ?? $rowLower['nomor hp'] ?? $rowLower['no hp'] ?? '';
            $formatPhone = MyFunction::phone_format((string)$valPhone);

            $valProvinsi = $rowLower['provinsi'] ?? '';
            $prov_id = null;
            if (!empty($valProvinsi)) {
                $prov_id = DB::table('provinsis')
                    ->where('name', 'LIKE', '%' . $valProvinsi . '%')
                    ->first();
            }

            $valKabupaten = $rowLower['kabupaten'] ?? '';
            $kab_id = null;
            if (!empty($valKabupaten)) {
                $kab_id = DB::table('kabupatens')
                    ->where('full_name', 'LIKE', '%' . $valKabupaten . '%')
                    ->first();
            }

            $valKecamatan = $rowLower['kecamatan'] ?? '';
            $kec_id = null;
            if (!empty($valKecamatan)) {
                $kec_id = DB::table('kecamatans')
                    ->where('name', 'LIKE', '%' . $valKecamatan . '%')
                    ->first();
            }

            $valTglLahir = $rowLower['tgl_lahir'] ?? $rowLower['tgl lahir'] ?? $rowLower['tanggal lahir'] ?? '';
            $tgl_lahir = !empty($valTglLahir) ? $valTglLahir : null;

            $valCategory = trim($rowLower['category'] ?? $rowLower['kategori'] ?? '');
            if (empty($valCategory)) {
                $bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $bulanStr = $bulanIndo[date('n') - 1];
                $valCategory = "Upload ({$bulanStr} " . date('Y') . ")";
            }

            $existingContact = DB::table($tableName)->where('phone', $formatPhone)
                ->where('category', $valCategory)
                ->first();

            $valJK = $rowLower['jenis kelamin'] ?? $rowLower['jenis_kelamin'] ?? $rowLower['gender'] ?? '';
            $jk = strtolower((string)$valJK);

            if (str_contains($jk, 'l')) {
                $jenis_kelamin = 'Laki-laki';
            } elseif (str_contains($jk, 'p')) {
                $jenis_kelamin = 'Perempuan';
            } else {
                $jenis_kelamin = null;
            }

            $data = [
                'sapaan' => $rowLower['sapaan'] ?? null,
                'panggilan' => $rowLower['panggilan'] ?? null,
                'name' => $rowLower['name'] ?? $rowLower['nama'] ?? null,
                'phone' => $formatPhone,
                'email' => $rowLower['email'] ?? null,
                'alamat' => $rowLower['alamat'] ?? null,
                'category' => $valCategory ?: null,
                'tgl_lahir' => $tgl_lahir,
                'provinsi' => $prov_id->id ?? null,
                'kabupaten' => $kab_id->id ?? null,
                'kecamatan' => $kec_id->id ?? null,
                'pekerjaan' => $rowLower['pekerjaan'] ?? null,
                'jenis_kelamin' => $jenis_kelamin,
                'agama' => $rowLower['agama'] ?? null,
                'parameter_1' => $rowLower['parameter_1'] ?? $rowLower['parameter 1'] ?? null,
                'parameter_2' => $rowLower['parameter_2'] ?? $rowLower['parameter 2'] ?? null,
                'parameter_3' => $rowLower['parameter_3'] ?? $rowLower['parameter 3'] ?? null,
                'parameter_4' => $rowLower['parameter_4'] ?? $rowLower['parameter 4'] ?? null,
                'parameter_5' => $rowLower['parameter_5'] ?? $rowLower['parameter 5'] ?? null,
            ];

            if ($existingContact) {

                $updateData = [];

                // Hanya update field yang sebelumnya kosong/null
                // foreach ($data as $key => $val) {
                //     if (!is_null($val) && (is_null($existingContact->$key) || empty($existingContact->$key))) {
                //         $updateData[$key] = $val;
                //     }
                // }

                foreach ($data as $key => $val) {
                    if (!is_null($val) && $val !== '') {
                        $updateData[$key] = $val;
                    }
                }

                if (!empty($updateData)) {
                    $updateData['updated_at'] = now(); // Perbarui waktu juga
                    DB::table($tableName)
                        ->where('phone', $formatPhone)
                        ->where('category', $valCategory)
                        ->update($updateData);
                }
            } else {
                DB::table($tableName)->insert($data);
                // Contact::create($data);
            }
            // }
        }
    }
}
