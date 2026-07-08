import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/routes/web.php'
with open(filepath, 'r') as f:
    content = f.read()

# Replace the middleware role_id !== 1 with role_id == 3 (blocking employees)
old_role_check = """        Route::group(['middleware' => function ($request, $next) {
            if (auth()->user()->role_id !== 1) {
                abort(403, 'Akses ditolak. Hanya pemilik akun yang dapat mengakses fitur ini.');
            }
            return $next($request);
        }], function () {"""

new_role_check = """        Route::group(['middleware' => function ($request, $next) {
            // Blokir akses untuk karyawan (role 3) ke pengaturan keuangan
            if (auth()->user()->role_id == 3) {
                abort(403, 'Akses ditolak. Hanya pemilik atau manajer yang dapat mengakses fitur ini.');
            }
            return $next($request);
        }], function () {"""
        
content = content.replace(old_role_check, new_role_check)

# Add invoice routes
invoice_routes = """
            Route::resource('finance-invoices', \Modules\Finance\Http\Controllers\FinanceInvoiceController::class)->names('finance-invoices');
            Route::post('finance-invoices/{id}/pay', [\Modules\Finance\Http\Controllers\FinanceInvoiceController::class, 'pay'])->name('finance-invoices.pay');
"""

content = content.replace("Route::resource('finance-mappings', MappingController::class)->names('finance-mappings');", 
                         "Route::resource('finance-mappings', MappingController::class)->names('finance-mappings');" + invoice_routes)

with open(filepath, 'w') as f:
    f.write(content)

print("Updated web.php")
