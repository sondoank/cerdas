import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/routes/web.php'
with open(filepath, 'r') as f:
    content = f.read()

new_routes = """
            Route::resource('finance-invoices', \Modules\Finance\Http\Controllers\FinanceInvoiceController::class)->names('finance-invoices');
            Route::post('finance-invoices/{id}/pay', [\Modules\Finance\Http\Controllers\FinanceInvoiceController::class, 'pay'])->name('finance-invoices.pay');
            Route::get('finance-invoices/{id}/pdf', [\Modules\Finance\Http\Controllers\FinanceInvoiceController::class, 'generatePdf'])->name('finance-invoices.pdf');
"""

content = re.sub(
    r"Route::resource\('finance-invoices', \\Modules\\Finance\\Http\\Controllers\\FinanceInvoiceController::class\)->names\('finance-invoices'\);\s*Route::post\('finance-invoices/\{id\}/pay', \[\\Modules\\Finance\\Http\\Controllers\\FinanceInvoiceController::class, 'pay'\]\)->name\('finance-invoices.pay'\);", 
    new_routes.strip(), 
    content
)

with open(filepath, 'w') as f:
    f.write(content)

print("Updated web.php with PDF route")
