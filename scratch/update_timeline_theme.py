import re

file_path = '/www/wwwroot/aiwhat.in/aiweb/resources/views/master-website.blade.php'

with open(file_path, 'r') as f:
    content = f.read()

# The vertical line
content = content.replace('via-white/10', 'via-gray-300 dark:via-white/10')

# The inner cards
content = content.replace('bg-white/5 p-5 md:p-6', 'bg-gray-50 dark:bg-white/5 p-5 md:p-6')
content = content.replace('border border-white/10', 'border border-gray-200 dark:border-white/10')
content = content.replace('group-hover:bg-white/[0.07]', 'group-hover:bg-gray-100 dark:group-hover:bg-white/[0.07]')

# The text inside the cards
content = content.replace('text-white/90 text-sm md:text-base', 'text-gray-700 dark:text-white/90 text-sm md:text-base')

# The icon nodes
content = content.replace('bg-bgDark2 border-2', 'bg-white dark:bg-bgDark2 border-2')

with open(file_path, 'w') as f:
    f.write(content)

print("Updated timeline classes for light/dark mode.")
