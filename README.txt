MATRI EXPRESS - Deploy guide
=============================
Files:
  index.html     -> main panel (login, booking, customers, SMS)
  sms_proxy.php  -> Green Web SMS proxy (PHP 7+, cURL lagbe)
  .htaccess      -> Apache/cPanel hosting-er jonno (HTTPS force)

Steps:
1. cPanel > File Manager > public_html (ba subdomain folder) e 3 ta file upload korun.
2. sms_proxy.php open kore edit korun:
     $TOKEN = Green Web API token
     $KEY   = nijer ekta secret key (jemon: Mx9k2Lp7Qa4Zt)
3. Browser-e https://matriexpress.xyz/ khulun. Admin login: admin / admin123
   (prothomei Settings > Users theke password change korun)
4. Admin hishebe SMS Log page > "Green Web SMS Gateway":
     API Token / Proxy Key = ei $KEY
     Proxy URL             = sms_proxy.php
     Auto-send tick dien > Save > "Send Test SMS"
5. Test SMS gele booking korlei auto SMS jabe.

Dhyan dien:
- Data browser-er localStorage-e thake (device-wise). Cache/browser data mochle data jabe.
- Excel(CSV) download ei hosting-e kaj korbe na; Print / PDF use korun.
- Green Web balance shesh hole SMS Failed hobe.
- Backup: Settings page-er niche "Backup / Restore". "Download Full Backup" = pura panel + sob data ekta .html file (ei file upload korleii data soho chalu). "Download Data Backup" = shudhu data (.json), "Restore from file" diye ferot anun.

v6 update:
- CN Correction: Booking report / delivery list-e "Edit" button. CN number same thake, shudhu data bodlay. Save button "Update CN" hoye jay.
- Delete: "Delete" button (confirm dey). Delete kora CN-er number abar use hoy na. Admin Settings > "CN Audit Log"-e theke Restore kora jay.
- CN print-e CN number boro (34px). Sticker-e CN No, LOT (jemon LOT 2/5) ar Destination onek boro.
