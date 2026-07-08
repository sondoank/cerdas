#!/bin/bash
echo "=== SYNCING CODE FROM PRODUCTION TO DEV ENVIRONMENT ==="

cp -v /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/routes/web.php /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/routes/web.php
cp -v /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/app/Http/Controllers/HrKpiController.php /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/app/Http/Controllers/HrKpiController.php
cp -v /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue

mkdir -p /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/app/Models
cp -v /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/app/Models/HrKpiTarget.php /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/app/Models/HrKpiTarget.php
cp -v /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/app/Models/HrKpiScore.php /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/app/Models/HrKpiScore.php
cp -v /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/app/Models/HrReimbursement.php /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/app/Models/HrReimbursement.php

mkdir -p /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/database/migrations
cp -v /www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/database/migrations/2026_05_20_000000_create_hr_kpi_and_reimbursements_tables.php /www/wwwroot/dev.aiwhat.in/aiweb/Modules/Attendance/database/migrations/2026_05_20_000000_create_hr_kpi_and_reimbursements_tables.php

echo "=== SYNC COMPLETE! ==="
