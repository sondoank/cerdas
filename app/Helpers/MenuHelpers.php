<?php

namespace App\Helpers;

use App\Models\Menu;
use Illuminate\Support\Facades\Auth;


class MenuHelpers
{
    public static function getMenu()
    {
        $menu = Menu::whereNull('parent_id')->select('id', 'name as title', 'url', 'icon', 'z_index')->get();
        $menu = $menu->map(function ($item) {
            $subMenus = Menu::where('parent_id', $item->id)->select('id', 'name as menuValue', 'url as route', 'icon', 'z_index')->get();
            $item->menu = $subMenus->map(function ($subItem) {
                // (!) jika ada ini dan env debug = true, maka akan hide sub menu
                if (!env('APP_DEBUG') && strpos($subItem->menuValue, '!') !== false) {
                    return false;
                }
                $subItem->active_link = $subItem->route;
                $subItem->hasSubRoute = false;
                $subItem->showSubRoute = false;
                return $subItem;
            });
            return $item;
        });
        return $menu;
    }

    public static function userMenu()
    {
        $user = Auth::user();
        $role_id = $user?->role_id;
        $isActive = $user?->exp_date ? \Carbon\Carbon::parse($user->exp_date)->isFuture() : false;

        // --- 1. BASE MENU (Shared Basics) ---
        $menus = [
            [
                "title" => "Main Menu",
                "showAsTab" => false,
                "separateRoute" => false,
                "menu" => [
                    [
                        "menuValue" => "Beranda",
                        "route" => "/dashboard",
                        "hasSubRoute" => false,
                        "showSubRoute" => false,
                        "icon" => "home",
                        "active_link" => "/dashboard",
                        "subMenus" => []
                    ],
                ]
            ],
        ];


        // --- 1.2 COMMON TOOLS (skip Daftar Artikel for demo accounts) ---
        $isDemoLimitedAccount = in_array($user?->email, ['posdemo@gmail.com']);

        if (!$isDemoLimitedAccount) {
            $menus[0]['menu'][] = [
                "menuValue" => "Daftar Artikel",
                "route" => "/blog-admin",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "file-text",
                "active_link" => "/blog-admin",
                "subMenus" => []
            ];
        }

        $menus[0]['menu'][] = [
            "menuValue" => "Percakapan",
            "route" => "/crm/chat",
            "hasSubRoute" => false,
            "showSubRoute" => false,
            "icon" => "message-circle",
            "active_link" => "/crm/chat",
            "subMenus" => []
        ];

        if ($isActive || $role_id === 1) {
            $menus[0]['menu'][] = [
                "menuValue" => "CRM",
                "route" => "/crm",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "server",
                "active_link" => "crm",
                "subMenus" => []
            ];
        }

        // --- AI CS Automator ---
        $aiCsAutomatorSubMenus = [
            [
                "menuValue" => "Pengaturan AI",
                "route" => "/setting-ai",
                "active_link" => "/setting-ai",
                "icon" => "settings"
            ]
        ];

        // --- 2. CONDITIONAL MODULES (ADS & Landingpage) ---
        if ($isActive || $user?->lp === 1 || $role_id === 1) {
            $aiCsAutomatorSubMenus[] = [
                "menuValue" => "Ai Data Source (ADS)",
                "route" => "/ai-data-source",
                "active_link" => "/ai-data-source",
                "icon" => "database"
            ];
        }

        $menus[0]['menu'][] = [
            "menuValue" => "AI CS Automator",
            "route" => "#",
            "hasSubRoute" => true,
            "showSubRoute" => false,
            "icon" => "cpu",
            "active_link" => "ai-cs-automator",
            "subMenus" => $aiCsAutomatorSubMenus
        ];

        // --- 3. PREMIUM / ADMIN ONLY LINKS ---

        if ($user?->lp === 1 || $role_id === 1) {
            $menus[0]['menu'][] = [
                "menuValue" => "Landingpage",
                "route" => "#",
                "hasSubRoute" => true,
                "showSubRoute" => false,
                "icon" => "globe",
                "active_link" => "landingpage",
                "subMenus" => [
                    [
                        "menuValue" => "Landing Page v-1",
                        "route" => "/landingpage",
                        "active_link" => "/landingpage",
                        "icon" => "globe"
                    ],
                    [
                        "menuValue" => "Landing Page Pro",
                        "route" => "/landingpage-pro",
                        "active_link" => "/landingpage-pro",
                        "icon" => "layout"
                    ]
                ]
            ];
        }

        // --- TOOLS GROUP (after Landing Page Pro, before WHATSAPP OFFICIAL) ---
        $toolsMenu = [];

        if ($user?->access_ams ?? false) {
            $toolsMenu[] = [
                "menuValue" => "Ai Media Studio (AMS)",
                "route" => "/ams",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "image",
                "active_link" => "/ams",
                "subMenus" => []
            ];
        }

        if (!$isDemoLimitedAccount && ($user?->access_apk ?? false)) {
            $toolsMenu[] = [
                "menuValue" => "APK Mobile Agen",
                "route" => "/crm/mobile-agent",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "smartphone",
                "active_link" => "/crm/mobile-agent",
                "subMenus" => []
            ];
        }

        // Tools menu is built here but pushed to $menus later (after Ekosistem)

        // --- EKOSYSTEM GROUP ---
        $ekosystemMenu = [];

        if ($user?->access_toko_pintar ?? false) {
            $ekosystemMenu[] = [
                "menuValue" => "Toko Pintar",
                "route" => "#",
                "hasSubRoute" => true,
                "showSubRoute" => false,
                "icon" => "shopping-bag",
                "icon_color" => "#f59e0b",
                "active_link" => "toko-pintar",
                "subMenus" => [
                    [
                        "menuValue" => "Dashboard Toko",
                        "route" => "/toko-pintar",
                        "active_link" => "/toko-pintar",
                        "icon" => "home"
                    ],
                    [
                        "menuValue" => "Kelola Produk",
                        "route" => "/toko-pintar/products",
                        "active_link" => "/toko-pintar/products",
                        "icon" => "box"
                    ],
                    [
                        "menuValue" => "Desain Toko",
                        "route" => "/toko-pintar/design",
                        "active_link" => "/toko-pintar/design",
                        "icon" => "layout"
                    ],
                    [
                        "menuValue" => "Pengaturan Toko",
                        "route" => "/toko-pintar/settings",
                        "active_link" => "/toko-pintar/settings",
                        "icon" => "settings"
                    ]
                ]
            ];
        }

        // 2. POS KASIR
        if ($user?->access_pos ?? false) {
            $ekosystemMenu[] = [
                "menuValue" => "POS Kasir",
                "route" => "#",
                "hasSubRoute" => true,
                "showSubRoute" => false,
                "icon" => "shopping-cart",
                "active_link" => "pos",
                "subMenus" => [
                    [
                        "menuValue" => "Dashboard Kasir",
                        "route" => "/pos",
                        "active_link" => "/pos",
                        "icon" => "home"
                    ],
                    [
                        "menuValue" => "Manajemen Kasir",
                        "route" => "/pos/registers",
                        "active_link" => "/pos/registers",
                        "icon" => "monitor"
                    ],
                    [
                        "menuValue" => "Pengaturan Kasir",
                        "route" => "/pos/settings",
                        "active_link" => "/pos/settings",
                        "icon" => "settings"
                    ],
                    [
                        "menuValue" => "Kelola Promosi",
                        "route" => "/pos/promotions",
                        "active_link" => "/pos/promotions",
                        "icon" => "gift"
                    ],
                    [
                        "menuValue" => "Loyalty Program",
                        "route" => "/loyalty",
                        "active_link" => "/loyalty",
                        "icon" => "award"
                    ]
                ]
            ];
        }

        // 6. GUDANG & MANUFAKTUR
        $supplyChainSubMenus = [
            [
                "menuValue" => "Dashboard Inventory",
                "route" => "/inventory",
                "active_link" => "/inventory",
                "icon" => "home"
            ],
            [
                "menuValue" => "Kelola Produk",
                "route" => "/inventory/products",
                "active_link" => "/inventory/products",
                "icon" => "box"
            ],
            [
                "menuValue" => "Transaksi",
                "route" => "/inventory/transactions",
                "active_link" => "/inventory/transactions",
                "icon" => "repeat"
            ],
            [
                "menuValue" => "Promosi",
                "route" => "/inventory/promotions",
                "active_link" => "/inventory/promotions",
                "icon" => "zap"
            ],
            [
                "menuValue" => "Supplier",
                "route" => "/inventory/suppliers",
                "active_link" => "/inventory/suppliers",
                "icon" => "truck"
            ],
            [
                "menuValue" => "Pengaturan",
                "route" => "/inventory/settings",
                "active_link" => "/inventory/settings",
                "icon" => "settings"
            ]
        ];
        if ($role_id === 1) {
            $supplyChainSubMenus[] = [
                "menuValue" => "Procurement",
                "route" => "/procurement",
                "active_link" => "/procurement",
                "icon" => "truck"
            ];
            $supplyChainSubMenus[] = [
                "menuValue" => "Production",
                "route" => "/production",
                "active_link" => "/production",
                "icon" => "tool"
            ];
        }

        if ($user?->access_inventory ?? false) {
            $ekosystemMenu[] = [
                "menuValue" => "Inventory & Produk",
                "route" => "#",
                "hasSubRoute" => true,
                "showSubRoute" => false,
                "icon" => "package",
                "icon_color" => "#f59e0b",
                "active_link" => "supply-chain",
                "subMenus" => $supplyChainSubMenus
            ];
        }

        // 3. ABSENSI
        if ($user?->access_attendance ?? false) {
            $ekosystemMenu[] = [
                "menuValue" => "Absensi",
                "route" => "#",
                "hasSubRoute" => true,
                "showSubRoute" => false,
                "icon" => "user-check",
                "icon_color" => "#f59e0b",
                "active_link" => "absensi-group",
                "subMenus" => [
                    [
                        "menuValue" => "Dashboard Absen",
                        "route" => "/absensi?tab=live",
                        "active_link" => "/absensi?tab=live",
                        "icon" => "activity"
                    ],
                    [
                        "menuValue" => "Jadwal & Shift",
                        "route" => "/absensi?tab=schedules",
                        "active_link" => "/absensi?tab=schedules",
                        "icon" => "calendar"
                    ],
                    [
                        "menuValue" => "Izin & Cuti",
                        "route" => "/absensi?tab=leaves",
                        "active_link" => "/absensi?tab=leaves",
                        "icon" => "file-text"
                    ],
                    [
                        "menuValue" => "Mesin Absen",
                        "route" => "/absensi?tab=devices",
                        "active_link" => "/absensi?tab=devices",
                        "icon" => "server"
                    ],
                    [
                        "menuValue" => "Template Notif",
                        "route" => "/absensi?tab=templates",
                        "active_link" => "/absensi?tab=templates",
                        "icon" => "mail"
                    ],
                    [
                        "menuValue" => "Pengaturan Absensi",
                        "route" => "/absensi?tab=settings",
                        "active_link" => "/absensi?tab=settings",
                        "icon" => "settings"
                    ]
                ]
            ];
        }

        // 4. KELOLA HRD & PAYROLL
        $hrdSubMenus = [
            [
                "menuValue" => "Dashboard HRD",
                "route" => "/attendance?tab=dashboard",
                "active_link" => "/attendance?tab=dashboard",
                "icon" => "pie-chart"
            ],
            [
                "menuValue" => "Karyawan",
                "route" => "/attendance?tab=employees",
                "active_link" => "/attendance?tab=employees",
                "icon" => "user"
            ]
        ];

        $hrdSubMenus[] = [
            "menuValue" => "Payroll",
            "route" => "/attendance?tab=payroll",
            "active_link" => "/attendance?tab=payroll",
            "icon" => "wallet"
        ];

        $hrdSubMenus[] = [
            "menuValue" => "KPI",
            "route" => "/attendance?tab=kpi",
            "active_link" => "/attendance?tab=kpi",
            "icon" => "star"
        ];
        
        $hrdSubMenus[] = [
            "menuValue" => "Template",
            "route" => "/attendance?tab=templates",
            "active_link" => "/attendance?tab=templates",
            "icon" => "layout"
        ];

        $hrdSubMenus[] = [
            "menuValue" => "Pengaturan HRD",
            "route" => "/attendance?tab=settings",
            "active_link" => "/attendance?tab=settings",
            "icon" => "settings"
        ];

        if ($user?->access_hrd_payroll ?? false) {
            $ekosystemMenu[] = [
                "menuValue" => "Kelola HRD & Payroll",
                "route" => "#",
                "hasSubRoute" => true,
                "showSubRoute" => false,
                "icon" => "users",
                "icon_color" => "#f59e0b",
                "active_link" => "hrd-group",
                "subMenus" => $hrdSubMenus
            ];
        }

        // 5. KEUANGAN & AKUNTANSI
        $financeSubMenus = [
            [
                "menuValue" => "Overview",
                "route" => "/finance?tab=dashboard",
                "active_link" => "/finance?tab=dashboard",
                "icon" => "chart-line"
            ],
            [
                "menuValue" => "Riwayat",
                "route" => "/finance?tab=journals",
                "active_link" => "/finance?tab=journals",
                "icon" => "list-ul"
            ],
            [
                "menuValue" => "Utang/Piutang",
                "route" => "/finance?tab=invoices",
                "active_link" => "/finance?tab=invoices",
                "icon" => "file-invoice-dollar"
            ],
            [
                "menuValue" => "Rekon Bank",
                "route" => "/finance?tab=recon",
                "active_link" => "/finance?tab=recon",
                "icon" => "university"
            ],
            [
                "menuValue" => "Laporan",
                "route" => "/finance?tab=analytics",
                "active_link" => "/finance?tab=analytics",
                "icon" => "chart-pie"
            ],
            [
                "menuValue" => "Pengaturan",
                "route" => "/finance?tab=settings",
                "active_link" => "/finance?tab=settings",
                "icon" => "sliders-h"
            ]
        ];

        if ($role_id === 1) {
            $financeSubMenus[] = [
                "menuValue" => "Jurnal & Pembukuan",
                "route" => "/accounting",
                "active_link" => "/accounting",
                "icon" => "book"
            ];
        }

        if ($user?->access_finance ?? false) {
            $ekosystemMenu[] = [
                "menuValue" => "Keuangan & Akuntansi",
                "route" => "#",
                "hasSubRoute" => true,
                "showSubRoute" => false,
                "icon" => "briefcase",
                "icon_color" => "#f59e0b",
                "active_link" => "finance",
                "subMenus" => $financeSubMenus
            ];
        }


        // 5b. MANAJEMEN ASET
        if ($user?->access_manajemen_aset ?? false) {
            $ekosystemMenu[] = [
                "menuValue" => "Manajemen Aset",
                "route" => "#",
                "hasSubRoute" => true,
                "showSubRoute" => false,
                "icon" => "monitor",
                "icon_color" => "#ffd700",
                "active_link" => "asset",
                "subMenus" => [
                    [
                        "menuValue" => "Dashboard Aset",
                        "route" => "/asset?tab=dashboard",
                        "active_link" => "/asset?tab=dashboard",
                        "icon" => "pie-chart"
                    ],
                    [
                        "menuValue" => "Master Aset",
                        "route" => "/asset?tab=master",
                        "active_link" => "/asset?tab=master",
                        "icon" => "box"
                    ],
                    [
                        "menuValue" => "Serah Terima",
                        "route" => "/asset?tab=assignment",
                        "active_link" => "/asset?tab=assignment",
                        "icon" => "users"
                    ],
                    [
                        "menuValue" => "Perawatan",
                        "route" => "/asset?tab=maintenance",
                        "active_link" => "/asset?tab=maintenance",
                        "icon" => "tool"
                    ],
                    [
                        "menuValue" => "Audit Aset",
                        "route" => "/asset/audit",
                        "active_link" => "/asset/audit",
                        "icon" => "maximize"
                    ],
                    [
                        "menuValue" => "Pengaturan",
                        "route" => "/asset?tab=settings",
                        "active_link" => "/asset?tab=settings",
                        "icon" => "settings"
                    ]
                ]
            ];
        }

        // 7. DATA JELAJAH
        $isDataJelajahDomain = in_array(request()->getHost(), ['dev.aiwhat.in', 'localhost', '127.0.0.1', 'aiwhat.in', 'www.aiwhat.in']);
        if ($isDataJelajahDomain) {
            $dataJelajahSubMenus = [
                [
                    "menuValue" => "Pencarian",
                    "route" => "/data-jelajah/search",
                    "active_link" => "/data-jelajah/search"
                ],
                [
                    "menuValue" => "Data Sementara",
                    "route" => "/data-jelajah/temp",
                    "active_link" => "/data-jelajah/temp"
                ]
            ];
            
            if ($role_id === 1) {
                $dataJelajahSubMenus[] = [
                    "menuValue" => "Master Data",
                    "route" => "/data-jelajah/master",
                    "active_link" => "/data-jelajah/master"
                ];
            }

            $dataJelajahSubMenus = array_merge($dataJelajahSubMenus, [
                [
                    "menuValue" => "Bank Data",
                    "route" => "/data-jelajah/bank",
                    "active_link" => "/data-jelajah/bank"
                ],
                [
                    "menuValue" => "Peta Kanvas",
                    "route" => "/data-jelajah/map",
                    "active_link" => "/data-jelajah/map"
                ],
                [
                    "menuValue" => "Lead Prospector",
                    "route" => "/data-jelajah/prospect",
                    "active_link" => "/data-jelajah/prospect"
                ],
                [
                    "menuValue" => "Pengaturan Scraper",
                    "route" => "/data-jelajah/settings",
                    "active_link" => "/data-jelajah/settings"
                ],
                [
                    "menuValue" => "Log & Statistik",
                    "route" => "/data-jelajah/logs",
                    "active_link" => "/data-jelajah/logs"
                ]
            ]);

            if ($user?->access_crm ?? false) {
                $ekosystemMenu[] = [
                    "menuValue" => "Data Jelajah",
                    "route" => "#",
                    "hasSubRoute" => true,
                    "showSubRoute" => false,
                    "icon" => "compass",
                    "active_link" => "data-jelajah",
                    "subMenus" => $dataJelajahSubMenus
                ];
            }
        }

        // 8. KALKULATOR PINTAR
        if (!$isDemoLimitedAccount && ($user?->access_calculator ?? false)) {
            $ekosystemMenu[] = [
                "menuValue" => "Kalkulator Pintar",
                "route" => "/smart-calculator",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "pie-chart",
                "active_link" => "/smart-calculator",
                "subMenus" => []
            ];
        }

        if (($role_id === 1 || in_array($user?->email, ['geraikitakita@gmail.com', 'lisonahmad@gmail.com', 'toserbapodomoro@gmail.com', 'posdemo@gmail.com', 'sehatbahagiacinta@gmail.com', 'fxacademyid@gmail.com', 'bchnilamongan@gmail.com'])) && !empty($ekosystemMenu)) {
            $filteredEkosystemMenu = $ekosystemMenu;
            if ($user?->email === 'geraikitakita@gmail.com') {
                $allowedMenus = ['Toko Pintar', 'Kelola HRD & Payroll', 'Absensi'];
                $filteredEkosystemMenu = array_values(array_filter($ekosystemMenu, function($menuItem) use ($allowedMenus) {
                    return in_array($menuItem['menuValue'], $allowedMenus);
                }));
            }
            if ($user?->email === 'toserbapodomoro@gmail.com') {
                $allowedMenus = ['Kelola HRD & Payroll', 'Absensi'];
                $filteredEkosystemMenu = array_values(array_filter($ekosystemMenu, function($menuItem) use ($allowedMenus) {
                    return in_array($menuItem['menuValue'], $allowedMenus);
                }));
            }
            if ($user?->email === 'posdemo@gmail.com') {
                $allowedMenus = ['POS Kasir', 'Inventory', 'Sistem Keuangan', 'Absensi', 'Kelola HRD'];
                $filteredEkosystemMenu = array_values(array_filter($ekosystemMenu, function($menuItem) use ($allowedMenus) {
                    return in_array($menuItem['menuValue'], $allowedMenus);
                }));
            }
            if ($user?->email === 'sehatbahagiacinta@gmail.com') {
                $allowedMenus = ['Inventory', 'Absensi', 'Toko Pintar'];
                $filteredEkosystemMenu = array_values(array_filter($ekosystemMenu, function($menuItem) use ($allowedMenus) {
                    return in_array($menuItem['menuValue'], $allowedMenus);
                }));
            }
            if ($user?->email === 'fxacademyid@gmail.com') {
                $allowedMenus = ['Data Jelajah'];
                $filteredEkosystemMenu = array_values(array_filter($ekosystemMenu, function($menuItem) use ($allowedMenus) {
                    return in_array($menuItem['menuValue'], $allowedMenus);
                }));
            }
            if ($user?->email === 'bchnilamongan@gmail.com') {
                $allowedMenus = ['Toko Pintar', 'Data Jelajah', 'Kelola HRD & Payroll', 'Keuangan & Akuntansi'];
                $filteredEkosystemMenu = array_values(array_filter($ekosystemMenu, function($menuItem) use ($allowedMenus) {
                    return in_array($menuItem['menuValue'], $allowedMenus);
                }));
            }

            if (!empty($filteredEkosystemMenu)) {
                $menus[] = [
                    "title" => app()->getLocale() == 'id' ? 'Ekosistem' : 'Ecosystem',
                    "showAsTab" => false,
                    "separateRoute" => false,
                    "menu" => $filteredEkosystemMenu
                ];
            }
        }

        if (!empty($toolsMenu) && !$isDemoLimitedAccount) {
            $menus[] = [
                "title" => "TOOLS",
                "showAsTab" => false,
                "separateRoute" => false,
                "menu" => $toolsMenu
            ];
        }

        if ($user?->access_wom ?? false) {
            $menus[] = [
                "title" => "WHATSAPP OFFICIAL",
                "showAsTab" => false,
                "separateRoute" => false,
                "menu" => [
                    [
                        "menuValue" => "WA Official (WOM)",
                        "route" => "#",
                        "hasSubRoute" => true,
                        "showSubRoute" => false,
                        "icon" => "check-circle",
                        "active_link" => "wom",
                        "subMenus" => [
                            [
                                "menuValue" => "Analitik (Status)",
                                "route" => "/wom/analytics",
                                "active_link" => "/wom/analytics",
                                "icon" => "bar-chart"
                            ],
                            [
                                "menuValue" => "Template Meta",
                                "route" => "/crm/meta-templates",
                                "active_link" => "/crm/meta-templates",
                                "icon" => "layout"
                            ],
                            [
                                "menuValue" => "Media Meta",
                                "route" => "/crm/meta-media",
                                "active_link" => "/crm/meta-media",
                                "icon" => "image"
                            ],
                            [
                                "menuValue" => "Katalog Produk",
                                "route" => "/crm/meta-catalogs",
                                "active_link" => "/crm/meta-catalogs",
                                "icon" => "shopping-bag"
                            ],
                            [
                                "menuValue" => "WhatsApp Flows",
                                "route" => "/crm/meta-flows",
                                "active_link" => "/crm/meta-flows",
                                "icon" => "list"
                            ],
                            [
                                "menuValue" => "Perangkat WOM",
                                "route" => "/device?provider=official",
                                "active_link" => "/device?provider=official",
                                "icon" => "smartphone"
                            ],
                            [
                                "menuValue" => "Log Debugging",
                                "route" => "/crm/meta-logs",
                                "active_link" => "/crm/meta-logs",
                                "icon" => "terminal"
                            ],
                            [
                                "menuValue" => "Broadcast WOM",
                                "route" => "/wom/broadcast",
                                "active_link" => "/wom/broadcast",
                                "icon" => "send"
                            ],
                        ]
                    ]
                ]
            ];
        }

        // --- ACCOUNT SETTINGS GROUP ---
        $accountSettingsMenu = [
            [
                "menuValue" => "Profile",
                "route" => "/profile",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "user",
                "active_link" => "/profile",
                "subMenus" => []
            ]
        ];

        if (!$isDemoLimitedAccount && $role_id !== 1 && (in_array($user?->produk, ['Personal', 'Free']) || !$user?->produk)) {
            $accountSettingsMenu[] = [
                "menuValue" => "Upgrade Paket",
                "route" => "/upgrade",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "trending-up",
                "active_link" => "/upgrade",
                "subMenus" => []
            ];
        }

        if (!$isDemoLimitedAccount && ($role_id === 1 || in_array($user?->produk, ['Office', 'Corporate']))) {
            $accountSettingsMenu[] = [
                "menuValue" => "Riwayat Transaksi",
                "route" => "/billing-history",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "file-text",
                "active_link" => "/billing-history",
                "subMenus" => []
            ];
        }

        if (!$isDemoLimitedAccount && ($role_id === 1 || ($isActive && in_array($user?->produk, ['Office', 'Corporate'])) || $user?->email === 'training@gmail.com')) {
            $accountSettingsMenu[] = [
                "menuValue" => "Automasi & Integrasi",
                "route" => "/integrasi",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "link",
                "active_link" => "/integrasi",
                "subMenus" => []
            ];
        }

        if (!$isDemoLimitedAccount) {
            $accountSettingsMenu[] = [
                "menuValue" => "Referral",
                "route" => "/referral",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "share",
                "active_link" => "/referral",
                "subMenus" => []
            ];

            $accountSettingsMenu[] = [
                "menuValue" => "Tutorial",
                "route" => "/tutorial",
                "hasSubRoute" => false,
                "showSubRoute" => false,
                "icon" => "film",
                "active_link" => "/tutorial",
                "subMenus" => []
            ];
        }

        $menus[] = [
            "title" => "ACCOUNT SETTINGS",
            "showAsTab" => false,
            "separateRoute" => false,
            "menu" => $accountSettingsMenu
        ];

        // --- 5. ADMIN TOOLS (Admin Only) ---
        if ($role_id === 1) {
            $menus[] = [
                "title" => "Super Admin",
                "showAsTab" => false,
                "separateRoute" => false,
                "menu" => [
                    [
                        "menuValue" => "ADMIN",
                        "route" => "admin",
                        "view" => true,
                        "hasSubRoute" => true,
                        "showSubRoute" => false,
                        "icon" => "shield",
                        "active_link" => "admin",
                        "subMenus" => [
                            [
                                "separateRoute" => true,
                                "menuValue" => "Notification",
                                "route" => "/notification",
                                "active_link" => "/notification",
                                "icon" => "bell",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Product",
                                "route" => "/produk",
                                "active_link" => "/produk",
                                "icon" => "package",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Discount",
                                "route" => "/diskon",
                                "active_link" => "/diskon",
                                "icon" => "gift",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Referral",
                                "route" => "/referral",
                                "active_link" => "/referral",
                                "icon" => "share",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Report",
                                "route" => "/report",
                                "active_link" => "/report",
                                "icon" => "archive",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Users",
                                "route" => "/users",
                                "active_link" => "/users",
                                "icon" => "users",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Order",
                                "route" => "/order",
                                "active_link" => "/order",
                                "icon" => "file-text",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Quarantine",
                                "route" => "/karantina",
                                "active_link" => "/karantina",
                                "icon" => "lock",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Package",
                                "route" => "/paket",
                                "active_link" => "/paket",
                                "icon" => "package",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Manajemen API Key",
                                "route" => "/ai-api-key",
                                "active_link" => "/ai-api-key",
                                "icon" => "key",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "API & Webhook",
                                "route" => "/apikey",
                                "active_link" => "/apikey",
                                "icon" => "code",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Email Broadcast",
                                "route" => "/super-admin/email-broadcast",
                                "active_link" => "/super-admin/email-broadcast",
                                "icon" => "mail",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Biaya",
                                "route" => "/super-admin/biaya",
                                "active_link" => "/super-admin/biaya",
                                "icon" => "dollar-sign",
                                "showAsTab" => false
                            ],
                            [
                                "separateRoute" => true,
                                "menuValue" => "Training Zoom",
                                "route" => "/admin/training-zoom",
                                "active_link" => "/admin/training-zoom",
                                "icon" => "video",
                                "showAsTab" => false
                            ],
                        ]
                    ]
                ]
            ];
        }

        return $menus;
    }

    public static function getMenuxxx()
    {
        return self::userMenu();
    }

    public static function logo()
    {
        // logo set ke cache

    }
}
