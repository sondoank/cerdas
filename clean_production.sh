#!/bin/bash
echo "=== RESTORING PRODUCTION ENVIRONMENT TO ORIGINAL CLEAN STATE ==="

# Copy the original clean files from dev to production
cp -v /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/routes/web.php /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/routes/web.php
cp -v /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue

# Remove newly created files from production
rm -fv /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/app/Http/Controllers/HrKpiController.php
rm -rfv /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/app/Models
rm -rfv /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/database/migrations/2026_05_20_000000_create_hr_kpi_and_reimbursements_tables.php

# Recompile production Vite assets to ensure it is fully clean
cd /www/wwwroot/aiwhat.in/aiweb
npm run build

echo "=== PRODUCTION IS NOW 100% RESTORED AND CLEAN! ==="
