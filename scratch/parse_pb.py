with open('/root/.gemini/antigravity/conversations/0835dde0-1239-4dea-966e-1bbcd69a330a.pb', 'rb') as f:
    header = f.read(100)
print("Hex header:")
print(header.hex())
print("Printable header:")
print(repr(header))
