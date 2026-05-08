cd C:\xampp\htdocs\ss14hub

# Promote by email
php artisan user:make-admin your-email@example.com

# Promote by user ID
php artisan user:make-admin 1

# Specify role (default is SysAdmin)
php artisan user:make-admin your-email@example.com --role=SysAdmin
php artisan user:make-admin your-email@example.com --role=ServerHubAdmin