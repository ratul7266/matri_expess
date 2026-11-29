MATRI EXPRESS - Deploy guide (Matri Express and Parcel Service)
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
- Backup: Settings page-er niche "Backup / Restore" > Download Backup. Notun domain/device-e gele
  oi page-e "Restore from file" diye ferot anun. Proti din/shopta-e backup nin.
