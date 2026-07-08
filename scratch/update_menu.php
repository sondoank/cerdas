<?php
$files = [
    '/www/wwwroot/aiwhat.in/aiweb/resources/views/master-website.blade.php',
    '/www/wwwroot/aiwhat.in/aiweb/resources/views/alur-ekosistem.blade.php'
];

foreach($files as $file) {
    $content = file_get_contents($file);
    
    // For Desktop Menu
    $desktopSearch = '<a href="{{ route(\'landingpage.universe\') }}" class="text-white hover:text-primaryColor transition">{{ __(\'Home\') }}</a>';
    $desktopReplace = $desktopSearch . "\n                    <a href=\"{{ route('landingpage.alur') }}\" class=\"text-white hover:text-primaryColor transition\">Alur Ekosistem <span class=\"ml-1 px-1.5 py-0.5 rounded text-[10px] bg-primaryColor text-bgDark1 font-bold\">NEW</span></a>";
    
    $content = str_replace($desktopSearch, $desktopReplace, $content);
    
    // For Mobile Menu (search for similar Home link inside mobile menu)
    $mobileSearch = '<a href="{{ route(\'landingpage.universe\') }}" class="block px-6 py-4 text-white hover:bg-white/5 border-b border-white/5">{{ __(\'Home\') }}</a>';
    if(strpos($content, $mobileSearch) !== false) {
        $mobileReplace = $mobileSearch . "\n                <a href=\"{{ route('landingpage.alur') }}\" class=\"block px-6 py-4 text-white hover:bg-white/5 border-b border-white/5\">Alur Ekosistem <span class=\"ml-2 px-2 py-0.5 rounded text-[10px] bg-primaryColor text-bgDark1 font-bold\">NEW</span></a>";
        $content = str_replace($mobileSearch, $mobileReplace, $content);
    }
    
    file_put_contents($file, $content);
}
echo "Menu updated successfully.\n";
