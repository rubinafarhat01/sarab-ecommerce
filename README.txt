SARAB RESTAURANT - DYNAMIC PHP WEBSITE (Admin Dashboard + MySQL)

SETUP (XAMPP, Windows)
1. XAMPP Control Panel: Apache aur MySQL ko Start karein.
2. Apni college wali web1 folder kholein (jis mein css, js, img folders hain).
   Is zip ki saari files/folders (index.php, admin, config, includes, sql, uploads, submit.php, js/forms.js)
   us folder mein copy karein. Agar poochay "replace?" to js folder ko Merge karein (main.js na hatayen).
   Purani index.html ka naam badal kar index_old.html kar dein (ya delete kar dein).
3. Poora folder C:\xampp\htdocs\web1 mein rakhein.
4. Browser: http://localhost/phpmyadmin -> Import -> sql/web1_db.sql choose karein -> Go.
   (Database web1_db khud ban jaye ga, sara text aur data us mein aa jaye ga.)
5. Website: http://localhost/web1/
6. Admin: http://localhost/web1/admin/login.php
   Pehli baar khulne par admin account banane ka form aayega - apna username/password khud rakhein.

DATABASE SETTINGS: config/db.php (XAMPP default: user root, password khali).

ADMIN SE KYA BADAL SAKTE HAIN
- Website Text & Images: har heading, paragraph, button, phone, email, address, footer, hero/about images.
- Menu items, categories, gallery, chefs, reviews, blog, history, opening hours, features, stats,
  navigation links, social links, form dropdowns: add / edit / delete / order.
- Customer data: reservations, contact messages, newsletter subscribers (website forms se aate hain).

SECURITY: password hashed hai, SQL prepared statements, output escaped, CSRF token, upload sirf images.
