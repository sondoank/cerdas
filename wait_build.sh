while ps aux | grep "[p]ython3 translate_keys.py" > /dev/null; do
    echo "Still running..."
    sleep 5
done
echo "Translation done! Building..."
npm run build && php artisan optimize:clear
