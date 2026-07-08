import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/app/Http/Controllers/AttendanceController.php'
with open(filepath, 'r') as f:
    content = f.read()

# I will find the injected code and replace it
start_marker = "// AUTO-JOURNALING KE MODUL FINANCE"
end_marker = "}"""

# Wait, this might be tricky to match using simple string replace.
# Let's use regex.
pattern = r"// AUTO-JOURNALING KE MODUL FINANCE.*?\}        \}"
replacement = """// AUTO-JOURNALING KE MODUL FINANCE
        if (class_exists(\Modules\Finance\Services\FinanceRecorderService::class)) {
            \Modules\Finance\Services\FinanceRecorderService::recordPayrollRun(
                $userId, 
                $totalDisbursed, 
                $payrollRun->id, 
                $payrollRun->period_start, 
                $payrollRun->period_end
            );
        }"""

new_content = re.sub(pattern, replacement, content, flags=re.DOTALL)

with open(filepath, 'w') as f:
    f.write(new_content)

print("Updated AttendanceController.php using FinanceRecorderService")
