মাইক্রো ড্রামা – পর্ব ১ (PHP 8.0+, MySQL, cURL, fileinfo)
1. ফোল্ডারটি হোস্টিং বা XAMPP-এর htdocs-এ রাখুন।
2. common/config.php-তে ডাটাবেসের তথ্য দিন।
3. ব্রাউজারে install.php খুলুন। Admin: admin / admin123 (প্রথমেই বদলাতে হবে)। ইনস্টলের পর install.php মুছে দিন।
4. লোকাল টেস্টে OTP_DEV_MODE=true করুন। লাইভে অবশ্যই false রাখবেন, নইলে যে কেউ যেকোনো নম্বরে লগইন করতে পারবে।
5. লাইভে SMS_URL ও SMS_SUCCESS দিন (আপনার SMS গেটওয়ের ডকুমেন্ট অনুযায়ী)।
6. Bunny-র জন্য BUNNY_LIBRARY ও BUNNY_TOKEN_KEY দিন এবং Bunny-তে Embed Token Authentication চালু করুন।
