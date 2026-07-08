<?php
$user = App\Models\User::where('username', 'murnisueb')->first();
if (!$user) {
    $user = new App\Models\User();
    $user->username = 'murnisueb';
}
$user->name = 'Murni Sueb';
$user->email = 'suebmurni@gmail.com';
$user->phone = '6282112908489';
$user->alamat = 'Bogor';
$user->company_name = 'Yuknik Shop';
$user->password = Hash::make('yuknikshop123');
$user->pass = 'yuknikshop123';
$user->role_id = 2;
$user->exp_date = \Carbon\Carbon::now()->addMonths(12);
$user->langganan = '12';
$user->ads_active = 1;
$user->media_active = 1;
$user->industry_profile = 'corporate';
$user->sapaan = 'Bapak/Ibu';
$user->panggilan = 'Murni';
if (!$user->kode_referral) {
    $user->kode_referral = 'murni' . rand(1000, 9999);
}
$user->credit_balance = 0;
$user->wa_rate_local = 850;
$user->wa_rate_global = 3500;
$user->save();
echo json_encode(['status' => 'success', 'user_id' => $user->id]) . "\n";
