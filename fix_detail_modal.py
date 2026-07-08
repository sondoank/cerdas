import re

with open('Modules/Attendance/Pages/Index.vue', 'r') as f:
    content = f.read()

# Fix PIN visibility and uppercase status
content = content.replace(
    '<span class="badge bg-slate-100 text-slate-600 border px-2 py-1"><i class="fas fa-fingerprint me-1"></i>PIN: {{ selectedDetailEmployee.pin || \'--\' }}</span>',
    '<span class="badge border px-2 py-1" style="background-color: #f1f5f9; color: #475569;"><i class="fas fa-fingerprint me-1"></i>PIN: {{ selectedDetailEmployee.pin || \'--\' }}</span>'
)

content = content.replace(
    '<span class="badge" :class="selectedDetailEmployee.employment_status === \'TETAP\' ? \'bg-success-subtle text-success border border-success-subtle\' : \'bg-warning-subtle text-warning border border-warning-subtle\'" style="padding: 4px 8px; font-size: 11px;">',
    '<span class="badge" :class="selectedDetailEmployee.employment_status && selectedDetailEmployee.employment_status.toUpperCase() === \'TETAP\' ? \'bg-success-subtle text-success border border-success-subtle\' : \'bg-warning-subtle text-warning border border-warning-subtle\'" style="padding: 4px 8px; font-size: 11px; text-transform: uppercase;">'
)

# And fix the display of KONTRAK vs TETAP
content = content.replace(
    '<i class="fas fa-briefcase me-1"></i>{{ selectedDetailEmployee.employment_status || \'KONTRAK\' }}',
    '<i class="fas fa-briefcase me-1"></i>{{ selectedDetailEmployee.employment_status ? selectedDetailEmployee.employment_status.toUpperCase() : \'KONTRAK\' }}'
)

with open('Modules/Attendance/Pages/Index.vue', 'w') as f:
    f.write(content)

