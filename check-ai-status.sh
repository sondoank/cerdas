#!/bin/bash

# AI System Health Check Script
# Usage: ./check-ai-status.sh

echo "========================================="
echo "🤖 AI System Health Check"
echo "========================================="
echo ""

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# 1. Check Queue Worker Status
echo "📊 1. Queue Worker Status"
echo "-----------------------------------------"
WORKER_STATUS=$(supervisorctl status aiwhat-worker:* 2>&1 | grep -o "RUNNING\|STOPPED\|FATAL")
if [ "$WORKER_STATUS" == "RUNNING" ]; then
    echo -e "${GREEN}✅ Queue Worker: RUNNING${NC}"
else
    echo -e "${RED}❌ Queue Worker: $WORKER_STATUS${NC}"
    echo "   Fix: supervisorctl restart aiwhat-worker:*"
fi
echo ""

# 2. Check Queue Length
echo "📦 2. Pending Jobs in Queue"
echo "-----------------------------------------"
QUEUE_LENGTH=$(redis-cli LLEN queues:whatsapp-messages 2>/dev/null || echo "0")
DELAYED_LENGTH=$(redis-cli ZCARD queues:whatsapp-messages:delayed 2>/dev/null || echo "0")
echo "   Active Jobs: $QUEUE_LENGTH"
echo "   Delayed Jobs: $DELAYED_LENGTH"
if [ "$QUEUE_LENGTH" -gt 10 ]; then
    echo -e "   ${YELLOW}⚠️  Warning: High queue backlog${NC}"
fi
echo ""

# 3. Check API Keys Status
echo "🔑 3. Gemini API Keys Status"
echo "-----------------------------------------"
cd /www/wwwroot/aiwhat.in/aiweb
php artisan tinker --execute="
\$keys = \Modules\SettingAi\Models\AiApiKey::where('provider', 'gemini')->where('is_active', true)->get();
echo '   Total Active Keys: ' . \$keys->count() . PHP_EOL;
\$totalUsage = \$keys->sum('usage_count');
\$totalMax = \$keys->sum('max_usage');
\$avgPercent = \$totalMax > 0 ? (\$totalUsage / \$totalMax) * 100 : 0;
echo '   Total Usage: ' . \$totalUsage . '/' . \$totalMax . ' (' . number_format(\$avgPercent, 1) . '%)' . PHP_EOL;
\$highErrors = \$keys->where('error_count', '>', 5)->count();
if (\$highErrors > 0) {
    echo '   ⚠️  Keys with high errors: ' . \$highErrors . PHP_EOL;
}
" 2>/dev/null
echo ""

# 4. Check Recent Worker Logs
echo "📝 4. Recent Worker Activity"
echo "-----------------------------------------"
if [ -f storage/logs/worker.log ]; then
    LAST_ACTIVITY=$(tail -1 storage/logs/worker.log 2>/dev/null | grep -oP '\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}' | head -1)
    if [ ! -z "$LAST_ACTIVITY" ]; then
        echo "   Last Activity: $LAST_ACTIVITY"
    else
        echo "   Last Activity: No recent logs"
    fi
    
    # Check for errors in last 20 lines
    ERROR_COUNT=$(tail -20 storage/logs/worker.log 2>/dev/null | grep -i "error\|exception\|failed" | wc -l)
    if [ "$ERROR_COUNT" -gt 0 ]; then
        echo -e "   ${YELLOW}⚠️  Recent errors found: $ERROR_COUNT${NC}"
        echo "   Check: tail -50 storage/logs/worker.log"
    fi
else
    echo -e "   ${YELLOW}⚠️  Worker log file not found${NC}"
fi
echo ""

# 5. Check Database Connection
echo "💾 5. Database Status"
echo "-----------------------------------------"
DB_CHECK=$(php artisan tinker --execute="
try {
    \$count = \Modules\SettingAi\Models\AiApiKey::count();
    echo '   ✅ Database: Connected (API Keys: ' . \$count . ')' . PHP_EOL;
} catch (\Exception \$e) {
    echo '   ❌ Database: Error - ' . \$e->getMessage() . PHP_EOL;
}
" 2>&1)
echo "$DB_CHECK"
echo ""

# 6. System Resources
echo "💻 6. System Resources"
echo "-----------------------------------------"
MEMORY=$(free -m | awk 'NR==2{printf "   Memory: %.1f%% used\n", $3*100/$2 }')
echo "$MEMORY"
DISK=$(df -h /www/wwwroot/aiwhat.in | awk 'NR==2{printf "   Disk: %s used\n", $5}')
echo "$DISK"
echo ""

# Summary
echo "========================================="
echo "📊 Summary"
echo "========================================="
if [ "$WORKER_STATUS" == "RUNNING" ] && [ "$QUEUE_LENGTH" -lt 50 ]; then
    echo -e "${GREEN}✅ System Status: HEALTHY${NC}"
else
    echo -e "${YELLOW}⚠️  System Status: NEEDS ATTENTION${NC}"
fi
echo ""
echo "For detailed logs:"
echo "  - Worker: tail -f storage/logs/worker.log"
echo "  - Laravel: tail -f storage/logs/laravel-\$(date +%Y-%m-%d).log"
echo ""
