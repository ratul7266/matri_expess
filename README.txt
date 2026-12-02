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

v7 update:
- Upazila dropdown-e "City / Thana areas" group (Dhaka: Mirpur, Uttara, Gulshan...; Gazipur: Tongi East/West...; Chattogram, Khulna, Rajshahi, Sylhet, Barishal, Rangpur, Narayanganj).
- Bangla language-e Division/District/Upazila dropdown Bangla nam-e dekhay.
- CN-er receiver address-e Division-o ashe.
- Sticker: shudhu logo rongin, baki shob kalo-sada (thermal printer-er jonno), jayga bhore boro lekha.

v8 update:
- Sticker size 3 x 4 inch (landscape: 4in wide x 3in tall). Printer-e label size 4x3 inch set korben, margin 0, scale 100%.

v9 update:
- Sticker size: width 2.9 inch x height 3.7 inch (portrait). Printer-e label size 2.9 x 3.7 inch, margin 0, scale 100%.

v10 update:
- CN-er prottek copy-te Bangla watermark: "সরকার ঘোষিত অবৈধ মাল দিলে তার বিরুদ্ধে আইনানুগ ব্যবস্থা নেওয়া হবে।"

v11 update:
- CN-er Bangla watermark soriye deoa hoyeche.
- CN-er prottek copy-r (Customer / Office / Delivery) nicher dike lal rongey notice: "সরকার ঘোষিত অবৈধ / নিষিদ্ধ পণ্য বুকিং করা হলে অথবা তথ্য গোপন করে বুকিং করা হলে তার বিরুদ্ধে আইনানুগ ব্যবস্থা গ্রহণ করা হবে।"
