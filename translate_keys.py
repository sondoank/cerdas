import json
import urllib.request
import urllib.parse
import time

def translate(text):
    if not text.strip():
        return text
    url = "https://translate.googleapis.com/translate_a/single?client=gtx&sl=id&tl=en&dt=t&q=" + urllib.parse.quote(text)
    try:
        req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
        response = urllib.request.urlopen(req)
        data = json.loads(response.read().decode('utf-8'))
        return "".join([i[0] for i in data[0]])
    except Exception as e:
        print("Error translating:", text, e)
        return text

with open('missing_keys.json', 'r', encoding='utf-8') as f:
    keys = json.load(f)

with open('lang/en.json', 'r', encoding='utf-8') as f:
    en_dict = json.load(f)

print(f"Found {len(keys)} missing keys. Translating...")

for i, k in enumerate(keys):
    if k not in en_dict:
        # Check if it has specific placeholders like [nama], [waktu] so they don't break
        # We'll just rely on google translate not messing them up too much or we'll fix it if needed.
        translated = translate(k)
        en_dict[k] = translated
        if i % 10 == 0:
            print(f"Translated {i}/{len(keys)} keys...")
        time.sleep(0.5)

with open('lang/en.json', 'w', encoding='utf-8') as f:
    json.dump(en_dict, f, indent=4, ensure_ascii=False)

print("Translation completed and en.json updated!")
