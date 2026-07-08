import re

with open('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'r', encoding='utf-8') as f:
    content = f.read()

# We want to find matches for __('...') that might span multiple lines.
# Regular expression: __\('([^']*)'\)
# But wait, what if there are escaped quotes? The strings probably don't have them, or they do.
# Let's match __\(' followed by anything that is not a single quote, then '\)
def replacer(match):
    # Get the inner string
    inner = match.group(1)
    # Replace newlines and multiple spaces with a single space
    # but be careful not to remove spaces that were intentional, just condense whitespace
    inner_clean = re.sub(r'\s+', ' ', inner).strip()
    return f"__('{inner_clean}')"

new_content = re.sub(r"__\('([^']*)'\)", replacer, content, flags=re.DOTALL)

with open('/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Index.vue', 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Done")
