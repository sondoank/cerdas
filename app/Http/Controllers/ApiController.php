<?php

namespace App\Http\Controllers;

use App\Helpers\MyFunction;
use App\Models\DataRegistrasi;
use App\Models\Diskon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Order\Models\Order;
use Modules\Pakets\Models\Paket;

class ApiController extends Controller
{

    function storeSeminar(Request $request)
    {
        // Log::info($request->all());
        // return response()->json([
        //     'status' => 'success',
        //     'data' => $request->all()
        // ]);

        // $request->validate([
        //     'phone' => 'required|unique:orders,phone|unique:users,phone',
        //     'email' => 'required|email|unique:orders,email|unique:users,email',
        //     'nama' => 'required',
        // ]);

        $phone = MyFunction::phone_format($request->phone);
        $phoneOrder = Order::where('phone', $phone)->first();
        $phoneUser = User::where('phone', $phone)->first();

        if ($phoneOrder || $phoneUser) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nomor telepon sudah terdaftar'
            ]);
        }
        $emailOrder = Order::where('email', $request->email)->first();
        $emailUser = User::where('email', $request->email)->first();
        if ($emailOrder || $emailUser) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email sudah terdaftar'
            ]);
        }

        $paket = Paket::where('id', $request->paket)->first();
        // return response()->json([
        //     'status' => 'error',
        //     'data' => $paket
        // ]);
        //     // dd($paket);
        $bayare = 0;
        if ($request->langganan == '1') {
            $bayare = $paket->perbulan;
        } else if ($request->langganan == '6') {
            $bayare = $paket->persemester;
        } else if ($request->langganan == '12') {
            $bayare = $paket->pertahun;
        }

        if ($request->kode_promo) {
            $diskon = Diskon::where('kode_diskon', $request->kode_promo)->first();
            if ($diskon) {
                $bayare = $bayare - $diskon->total_diskon;
            }
        }

        try {
            $registrasi = new Order();
            $registrasi->sapaan = $request->sapaan;
            $registrasi->panggilan = $request->panggilan;
            $registrasi->name = $request->nama ?? 'nama';
            $registrasi->email = $request->email;
            $registrasi->phone = $phone ?? $request->phone;
            $registrasi->alamat = $request->kota;
            $registrasi->produk = $paket->name;
            $registrasi->sewa = $request->langganan;
            $registrasi->bayar = $bayare;
            $registrasi->paket = 'Pro';
            $registrasi->status = 0;
            $registrasi->status_bayar = 0;
            $registrasi->save();

            $order_id = $registrasi->id;

            // update nominal bayar
            $totalBayar = $bayare + $order_id;
            Order::where('id', $order_id)->update(['bayar' => $totalBayar]);

            return response()->json([
                'status' => 'success',
                'message' => $totalBayar
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Data registrasi seminar gagal disimpan'
            ]);
        }
    }

    function dataOrder()
    {
        $data = Order::get();
        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    function dataPaket()
    {
        $data = Paket::get();
        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    function cekSeminar()
    {
        try {
            $phone = MyFunction::phone_format(request()->phone);
            $data = DB::table('orders')->where('phone', $phone)->first();
            return response()->json([
                'status' => 'success',
                'data' => $data
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }
}
