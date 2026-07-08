import json

with open('missing_keys.json', 'r') as f:
    keys = json.load(f)

for k in keys:
    print(f'  {repr(k)}: "",')
