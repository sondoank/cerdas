<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Daftar nama depan laki-laki Indonesia
$maleNames = [
    'ahmad','achmad','agus','andi','andri','andre','anton','arif','arifin','arip','aris','ariston','arjuna',
    'ardinal','asep','ahsan','bambang','bayu','budi','budiono','dani','dedy','deni','denny','devi','dian','didik',
    'dody','doni','dudi','dwi','edy','eko','eka','faizin','fandi','ferdi','fernando','firman','fuad','gilang',
    'gunawan','hadi','halim','hendra','hendi','herman','hudi','husein','husni','imam','irwan','ismail','jaka',
    'joko','joko','karim','karimun','khozin','kiki','ledi','lucky','lutfi','mahfud','muhtarom','mulya','mulyono',
    'musin','nasruddin','njoto','nufi','nurfauzi','nurkhozin','panji','purnomo','ragil','rahmat','randy','restu',
    'ribowo','ridwan','rizal','risal','rohmat','rudi','saad','sabran','saefudin','said','samuel','santoso',
    'seven','sidik','sony','sukarno','sulkifli','supriadi','suroto','surya','sutoyo','suparno',
    'taufik','tommy','wagimin','wahyu','wisnu','wiyoto','yudi','yazid','zulhendri','zulkifli','dzaky',
    'fadhil','muhammadrsl','syafrizon','muchtarom','achmad','achmed','abdl','abdu','abdur','abu','ali',
    'andi','budi','cipto','dedi','eddy','fajar','galih','hendra','iwan','januar','khoirul','latif','mario',
    'nandang','otto','prasetyo','reza','satria','teguh','ucok','victor','wawan','xander','yanto','zainul',
    'bagus','ardit','candra','hanif','irfan','jamil','karyo','leo','made','nurul_male','ogi','pandu',
    'qodir','randi','sigit','triyono','usman','veri','wahid','xian','yosua','zaenul','ardhi','trisuryastore',
    'devalipo','mikoo','jaya','md','abdurahman','abdurrahman',
];

// Daftar nama depan perempuan Indonesia
$femaleNames = [
    'anita','ani','anik','annisa','artika','asih','ayu','bunga','citra','dedeh','dewi','dina','dini','dita',
    'diyah','dyah','ela','elisa','ema','eni','erna','eva','evi','fanny','fatimah','fitri','fia','fitria',
    'hana','hani','ika','iin','indah','ines','intan','irma','isma','istiqomah','juleha','jumiah','karin',
    'kartika','khusnul','kristina','laila','leli','lestari','lidya','lili','linda','lisna','lulu','maharani',
    'maida','maryam','maya','mega','mela','mercy','mina','murni','nadia','nanik','nani','nay','novi','novita',
    'novia','nia','niken','nisa','nita','noer','nina','nur','nurfatiani','nurhayati','nurhidayah','nurlela',
    'nursanti','nurwati','nuryani','parti','peny','popi','puji','rahayu','rani','ratna','reni','retno','rina',
    'rini','ririn','rita','rizka','riska','rosa','rosdiana','ruhul','saida','sari','siti','siti','sitiromlah',
    'sri','suci','sumi','sumiati','supri','susilowati','titi','titik','tria','tuti','ulfi','uma','ummi',
    'uni','upik','uswatun','vera','vina','vita','wahyuni','wartini','wati','widyawati','winda','windy','yani',
    'yeni','yenny','yohana','yuliana','yuli','zulaifah','zulaikha','eka_f','eni_f',
    'dwi_f','tri','caturwati','panca','nona','rr','dodoh','diah','hayati','mujiati','purnamiaty',
    'nufi','wikhda','lathifah','murniati','damayanti','lempung','waluyati','rahmawati','afifah',
    'salampessy','pasande','kumalasari','setiawati',
];

function detectGender(string $fullName, array $maleNames, array $femaleNames): string {
    $parts = preg_split('/[\s,_.]+/', strtolower($fullName));
    
    // Cek dari DB jika ada kata kunci sapaan jelas
    $femaleKeywords = ['bu','ibu','siti','sri','ny.','nyonya','dr','dr.','hj','hj.'];
    $maleKeywords   = ['pak','bpk','bapak','h.','kh.','ust','ustadz','drs','ir.'];
    
    foreach ($parts as $part) {
        if (in_array($part, $femaleKeywords)) return 'P';
        if (in_array($part, $maleKeywords))   return 'L';
    }

    // Cek nama di daftar
    foreach ($parts as $part) {
        if (in_array($part, $femaleNames)) return 'P';
    }
    foreach ($parts as $part) {
        if (in_array($part, $maleNames)) return 'L';
    }

    // Heuristic akhiran nama Indonesia
    $firstName = $parts[0] ?? '';
    $femaleEndings = ['a','i','wati','yati','nti','ati','ani','ini','uni','sri','eni'];
    foreach ($femaleEndings as $end) {
        if (str_ends_with($firstName, $end) && strlen($firstName) > 3) return 'P';
    }

    return 'L'; // default laki-laki
}

$users = \App\Models\User::whereNotNull('exp_date')
    ->where('exp_date', '<', now())
    ->select('id', 'name', 'phone', 'email', 'exp_date', 'sapaan', 'jenis_kelamin')
    ->get();

$results = [];
foreach ($users as $user) {
    // Prioritaskan data yang sudah ada di DB
    if ($user->jenis_kelamin === 'L') {
        $gender = 'L';
        $sapaan = 'Pak';
    } elseif ($user->jenis_kelamin === 'P') {
        $gender = 'P';
        $sapaan = 'Bu';
    } else {
        $gender = detectGender($user->name, $maleNames, $femaleNames);
        $sapaan = $gender === 'P' ? 'Bu' : 'Pak';
    }

    $results[] = [
        'id'       => $user->id,
        'sapaan'   => $sapaan,
        'name'     => $user->name,
        'phone'    => $user->phone,
        'email'    => $user->email,
        'exp_date' => $user->exp_date,
        'gender'   => $gender,
    ];
}

// Simpan ke JSON
file_put_contents('/tmp/expired_with_gender.json', json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Generate CSV
$fp = fopen('/www/wwwroot/aiwhat.in/aiweb/public/expired_accounts_with_sapaan.csv', 'w');
fputcsv($fp, ['ID', 'Sapaan', 'Nama', 'Phone', 'Email', 'Expired Date', 'Gender']);
foreach ($results as $row) {
    fputcsv($fp, $row);
}
fclose($fp);

$male   = count(array_filter($results, fn($r) => $r['gender'] === 'L'));
$female = count(array_filter($results, fn($r) => $r['gender'] === 'P'));

echo "Total: " . count($results) . " akun\n";
echo "Laki-laki (Pak): $male\n";
echo "Perempuan (Bu): $female\n";
echo "CSV saved: public/expired_accounts_with_sapaan.csv\n";
echo "JSON saved: /tmp/expired_with_gender.json\n";
