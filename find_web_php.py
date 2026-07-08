import json

path = '/root/.gemini/antigravity-ide/brain/81f1c256-2622-425b-b1fe-d864588480e1/.system_generated/logs/transcript_full.jsonl'
with open(path, 'r') as f:
    for line in f:
        data = json.loads(line)
        if data.get('type') == 'SYSTEM_RESPONSE' or data.get('type') == 'PLANNER_RESPONSE':
            # Look for file view output
            if 'routes/web.php' in str(data):
                if data.get('type') == 'SYSTEM_RESPONSE' and 'Total Lines' in str(data):
                    print("Found file content in step", data.get('step_index'))
                    print(data.get('content')[:500])
