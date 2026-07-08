<?php

namespace App\Observers;

use App\Events\AntrianUpdated;
use App\Models\Antrian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AntrianObserver
{
    /**
     * Handle the Antrian "created" event.
     */
    // public function created(Antrian $antrian): void
    // {
    //     // dd('create', $antrian);
    //     $antrian = $antrian->fresh();
    //     // $user_id = $antrian->user_id_context;
    //     $user_id = $antrian->user_id;
    //     // Log::info('AntrianObserver created');
    //     if ($user_id) {
    //         $counts = $this->getAntrianCounts($user_id);
    //         $size = strlen(json_encode($counts));
    //         Log::info("Ukuran payload event create: " . $size . " bytes");
    //         // dd($counts);
    //         // Kirim data ke event
    //         // Log::info('AntrianObserver created', ['counts' => $counts]);
    //         event(new AntrianUpdated($counts));
    //     } else {
    //         Log::warning('User ID tidak ditemukan atau null');
    //     }
    // }

    /**
     * Handle the Antrian "updated" event.
     */
    public function updated(Antrian $antrian): void
    {

        // $user_id = $antrian->user_id_context;
        $antrian = $antrian->fresh(); // Ambil data terbaru dari database

        // Log::info('AntrianObserver updated');

        if ($antrian && $antrian->user_id) {
            $user_id = $antrian->user_id;   // dd('update', $antrian);
            // Log::info([$user_id]);
            $antrianModel = new Antrian();
            // $antrianModel->setDynamicTable("zu{$user_id}_antrians");
            $antrianModel->setDynamicTable($user_id);

            // Hitung ulang count status
            $counts = [
                'draft' => $antrianModel->where('status', 0)->count(),
                'pending' => $antrianModel->where('status', 1)->count(),
                'terkirim' => $antrianModel->where('status', 2)->count(),
                'gagal' => $antrianModel->where('status', 3)->count(),
            ];

            // Kirim hanya data yang berubah
            $changedData = [
                'id' => $antrian->id,
                // 'user_id' => $antrian->user_id,
                'phone' => $antrian->phone,
                // 'message' => $antrian->message,
                'status' => $antrian->status,
                // 'created_at' => $antrian->created_at,
                // 'updated_at' => $antrian->updated_at,
            ];
            // Log::info([$user_id, $changedData]);

            event(new AntrianUpdated([
                'user_id' => $user_id,
            ]));
            // $counts = $this->getAntrianCounts($user_id);
            // $size = strlen(json_encode($counts));
            // Log::info("Ukuran payload event update: " . $size . " bytes");
            // dd($counts);
            // Kirim data ke event
            // Log::info('AntrianObserver updated', ['counts' => $counts]);
            // event(new AntrianUpdated($counts));
        } else {
            Log::warning(['User ID tidak ditemukan atau null']);
        }
    }

    protected function getAntrianCounts($user_id)
    {
        $antrian = new Antrian();
        $antrian->setDynamicTable($user_id);
        // $antrian->setTable("zu{$user_id}_antrians");
        return [
            'draft' => $antrian->where('status', 0)->count(),
            'pending' => $antrian->where('status', 1)->count(),
            'terkirim' => $antrian->where('status', 2)->count(),
            'gagal' => $antrian->where('status', 3)->count(),
            'antrian' => $antrian->orderBy('id', 'desc')->get()->map(function ($data) {
                return [
                    'id' => $data->id,
                    'phone' => $data->phone,
                    'message' => $data->message,
                    'status' => $data->status,
                    'created_at' => $data->created_at,
                    'updated_at' => $data->updated_at,
                ];
            }),
        ];
    }

    /**
     * Handle the Antrian "deleted" event.
     */
    public function deleted(Antrian $antrian): void
    {
        $user_id = $antrian->user_id;
        if ($user_id) {
            event(new AntrianUpdated([
                'user_id' => $user_id,
            ]));
        } else {
            Log::warning('User ID tidak ditemukan atau null');
        }
    }

    /**
     * Handle the Antrian "restored" event.
     */
    public function restored(Antrian $antrian): void
    {
        //
    }

    /**
     * Handle the Antrian "force deleted" event.
     */
    public function forceDeleted(Antrian $antrian): void
    {
        //
    }
}
