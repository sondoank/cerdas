import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/app/Http/Controllers/FinanceController.php'
with open(filepath, 'r') as f:
    content = f.read()

# Add Invoice model import
import_old = """use Modules\\Finance\\Models\\FinanceMapping;"""
import_new = """use Modules\\Finance\\Models\\FinanceMapping;\nuse Modules\\Finance\\Models\\FinanceInvoice;"""
content = content.replace(import_old, import_new)

# Add invoices to index method
index_old = """        $mappings = FinanceMapping::where('user_id', $userId)->get();

        return Inertia::render('Finance::Index', ["""

index_new = """        $mappings = FinanceMapping::where('user_id', $userId)->get();
        $invoices = FinanceInvoice::where('user_id', $userId)->orderBy('created_at', 'desc')->get();

        return Inertia::render('Finance::Index', [
            'invoices' => $invoices,"""
            
content = content.replace(index_old, index_new)

with open(filepath, 'w') as f:
    f.write(content)

print("Updated FinanceController.php")
