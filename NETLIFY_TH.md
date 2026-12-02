# ใช้ WorkConnect กับ Netlify

**ข้อจำกัดสำคัญ:** Netlify รัน PHP ไม่ได้ และ WorkConnect ต้องใช้ PHP + ฐานข้อมูล (ล็อกอิน, ออเดอร์, อัปโหลด, Stripe)
ชุดนี้จึงทำให้ Netlify เป็น "หน้าด่าน": ส่งไฟล์ CSS/JS/รูปจาก CDN เอง แล้วส่งต่อทุกคำขออื่นไปยังเซิร์ฟเวอร์ PHP ของคุณ
ผู้ใช้เห็นแค่โดเมน `xxx.netlify.app` อย่างเดียว

## วิธีติดตั้ง

1. คัดลอก `netlify.toml` ไปไว้ที่รากโปรเจกต์ และ `scripts/netlify-build.sh` ไปไว้ในโฟลเดอร์ `scripts/`
2. ดีพลอยฝั่ง PHP ก่อน (ใช้ `Dockerfile` + `render.yaml` ที่มีอยู่แล้วบน Render ได้เลย) แล้วจดลิงก์ เช่น `https://workconnect.onrender.com`
   - ชั่วคราวใช้ ngrok ก็ได้ (ใส่ลิงก์ ngrok เป็น BACKEND_URL)
3. Push โปรเจกต์ขึ้น GitHub แล้ว Netlify → Add new site → Import from Git
   (ค่า build จะอ่านจาก `netlify.toml` เอง)
4. Netlify → Site configuration → Environment variables เพิ่ม:
   - `BACKEND_URL` = ลิงก์เซิร์ฟเวอร์ PHP (ไม่ต้องมี `/` ท้าย)
5. ฝั่งเซิร์ฟเวอร์ PHP ตั้ง `APP_URL` = `https://ชื่อไซต์.netlify.app` แล้วรีสตาร์ต
   (ลิงก์รีเซ็ตรหัสผ่าน, อีเมล, Stripe redirect จะได้ชี้มาที่ Netlify)
6. Deploy แล้วทดสอบ: หน้าแรก, ล็อกอิน, หน้า services, รูปปกบริการ

## ก่อนอัปขึ้น GitHub
- **ห้ามอัปโหลด** `.env`, `storage/` (มีฐานข้อมูลและแบ็กอัปจริง), `tmp/`
  `.gitignore` เดิมกันไว้แล้ว แต่ถ้าเคยอัปไปแล้วให้หมุนคีย์ Stripe/APP_ENCRYPTION_KEY ใหม่
- ตอนทดสอบใช้ `PAYMENT_MODE=demo` ต่อไป

## ข้อควรรู้
- Netlify proxy มีเวลารอสูงสุดราว 26 วินาที ต่อคำขอ ส่วนอัปเดตเรียลไทม์ผ่าน `?page=sync` (polling) ใช้ได้ แต่ `?page=stream` (SSE) อาจหลุดบ่อย
- Stripe webhook ให้ชี้ตรงไปที่ลิงก์เซิร์ฟเวอร์ PHP ไม่ต้องผ่าน Netlify
- ไฟล์ static (`assets/css`, `js`, `vendor`, `images`) ถูกคัดลอกตอน build ถ้าแก้ไฟล์เหล่านี้ต้อง deploy ใหม่
- ถ้า build ล้มเหลว ให้ดูบรรทัด ERROR ใน log (สคริปต์พิมพ์สาเหตุให้) ส่วนใหญ่คือ BACKEND_URL ไม่ได้ตั้ง และไม่ต้องตั้ง Node version เพราะสคริปต์ไม่ใช้ Node
- ถ้าต้องการให้ "ทำงานบน Netlify ล้วน ๆ" ต้องเขียนระบบหลังบ้านใหม่เป็น Netlify Functions (Node) + ฐานข้อมูลภายนอก ซึ่งเป็นงานใหญ่

## ตั้ง Render แบบเดโม (ไม่เสียเงิน)
ใช้ `render.yaml` ในชุดนี้แทนของเดิม (เก็บของเดิมเป็น `render.production.yaml`) ฐานข้อมูล: สร้างที่ Neon แล้วนำเนื้อหา `database/postgresql-schema.sql` ไปรันใน SQL Editor ของ Neon หนึ่งครั้ง
