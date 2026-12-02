from pathlib import Path
from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_LEFT
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import cm
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, PageBreak, Table, TableStyle

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / 'output' / 'pdf' / 'workconnect-complete-project-report-th.pdf'
FONT = '/Users/nattachai/Library/Fonts/THSarabunIT๙.ttf'

pdfmetrics.registerFont(TTFont('Thai', FONT))

styles = getSampleStyleSheet()
styles.add(ParagraphStyle(name='ThaiTitle', fontName='Thai', fontSize=30, leading=37, textColor=colors.HexColor('#0B1F3A'), alignment=TA_CENTER, spaceAfter=14))
styles.add(ParagraphStyle(name='ThaiSubtitle', fontName='Thai', fontSize=17, leading=23, textColor=colors.HexColor('#355070'), alignment=TA_CENTER))
styles.add(ParagraphStyle(name='ThaiH1', fontName='Thai', fontSize=24, leading=30, textColor=colors.HexColor('#0B1F3A'), spaceAfter=12))
styles.add(ParagraphStyle(name='ThaiH2', fontName='Thai', fontSize=16, leading=21, textColor=colors.HexColor('#0071E3'), spaceBefore=8, spaceAfter=7))
styles.add(ParagraphStyle(name='ThaiBody', fontName='Thai', fontSize=13.3, leading=19, textColor=colors.HexColor('#1D2939'), alignment=TA_LEFT, spaceAfter=9))
styles.add(ParagraphStyle(name='ThaiSmall', fontName='Thai', fontSize=10.5, leading=14, textColor=colors.HexColor('#475467')))
styles.add(ParagraphStyle(name='ThaiCallout', fontName='Thai', fontSize=13, leading=19, textColor=colors.HexColor('#102A43'), backColor=colors.HexColor('#EAF3FF'), borderColor=colors.HexColor('#A8C7FA'), borderWidth=.5, borderPadding=10, spaceBefore=8, spaceAfter=12))

pages = [
('ปกโครงการ', [
('WorkConnect', 'ตลาดกลางบริการฟรีแลนซ์แบบมีบทบาทผู้ใช้ ระบบคำสั่งซื้อ การชำระเงิน และการดูแลแพลตฟอร์ม'),
('รายงานฉบับสมบูรณ์', 'เอกสารนี้อธิบายการพัฒนาเว็บไซต์ตั้งแต่แนวคิดแรกจนถึงสภาพปัจจุบัน พร้อมเหตุผลของการเลือกเครื่องมือ โครงสร้าง การทำงานจริง ความเสี่ยง และแผนยกระดับสู่การใช้งานออนไลน์'),
('ขอบเขต', 'จัดทำจากโค้ด เอกสาร README, WORKCONNECT_STRUCTURE, OPERATIONS และผลตรวจระบบใน workspace ณ วันที่ 5 กันยายน 2026')]),
('สารบัญและวิธีอ่าน', [
('โครงเรื่อง', 'บทที่ 1-5 อธิบายปัญหาและแนวคิดผลิตภัณฑ์, บทที่ 6-14 อธิบายสถาปัตยกรรมและเครื่องมือ, บทที่ 15-23 ลงลึก workflow และข้อมูล, บทที่ 24-32 ครอบคลุมความปลอดภัย การทดสอบ การออนไลน์จริง และ roadmap.'),
('การอ่านแบบพอร์ต', 'อ่านบท 1, 2, 4, 6, 15, 24 และ 31 เพื่อเห็นภาพคุณค่าของโครงการและความสามารถเชิงวิศวกรรม.'),
('การอ่านแบบส่งต่อทีม', 'อ่านบท 7-14, 17-23 และ 25-30 เพื่อทราบไฟล์สำคัญ การดำเนินงาน และเงื่อนไขก่อน production.')]),
('1. จุดเริ่มต้นและปัญหาที่แก้', [
('โจทย์', 'งานฟรีแลนซ์มักกระจายอยู่ในแชตส่วนตัว การตกลงราคา หลักฐานการส่งงาน และสถานะงานไม่อยู่ในที่เดียว WorkConnect จึงเริ่มจากคำถามว่า “ทำอย่างไรให้ลูกค้าและผู้ให้บริการเห็นงานเดียวกัน ตัดสินใจง่าย และตรวจสอบย้อนหลังได้”.'),
('เป้าหมาย', 'สร้าง marketplace ที่มีบริการให้ค้นหา ผู้ใช้สมัครได้ตามบทบาท สั่งงาน ติดตามความคืบหน้า สนทนา ชำระเงิน และให้ผู้ดูแลควบคุมคุณภาพอย่างมีร่องรอย.'),
('เหตุผลเชิงผลิตภัณฑ์', 'ระบบไม่ได้พยายามเป็นแค่หน้าแสดงบริการ แต่เชื่อมการค้นหา การชำระเงิน และวงจรส่งมอบ เพื่อให้เกิด “งานที่จบได้” ไม่ใช่เพียงการจับคู่คน.')]),
('2. วิสัยทัศน์ผลิตภัณฑ์', [
('ผู้ใช้หลัก', 'ลูกค้าใช้ค้นหาและจ้างงาน, ผู้ขายสร้างบริการและส่งมอบงาน, ผู้ดูแลรักษาคุณภาพ ความปลอดภัย และการเงิน.'),
('คุณค่าที่ส่งมอบ', 'ลูกค้าเห็นบริการและสถานะที่ชัดเจน ผู้ขายมีพื้นที่จัดการงานและรายได้ ผู้ดูแลมีเครื่องมือจัดการข้อพิพาท ตรวจสอบรายการ และลดความเสี่ยง.'),
('หลักการออกแบบ', 'ลดความคลุมเครือด้วยสถานะงานที่อ่านได้, เก็บเหตุการณ์สำคัญเพื่อย้อนตรวจ, และแยกสิทธิ์ตามความรับผิดชอบของแต่ละบทบาท.')]),
('3. การกำหนดขอบเขต', [
('สิ่งที่รวม', 'บัญชีผู้ใช้, marketplace, service CRUD, checkout, wallet, Stripe-hosted PromptPay, order lifecycle, message, upload, notification, review, payout, dispute และ admin console.'),
('สิ่งที่แยกออก', 'การชำระเงินจริงและอีเมลจริงถูกออกแบบให้เปิดด้วย credentials production เท่านั้น ไม่ควรเปิดแบบจำลองเป็นเงินจริง.'),
('เหตุผล', 'การกำหนดขอบเขตทำให้ทีมสามารถพัฒนาแกน marketplace ให้สมบูรณ์ก่อน แล้วค่อยเชื่อมผู้ให้บริการภายนอกแบบควบคุมความเสี่ยง.')]),
('4. สถาปัตยกรรมภาพรวม', [
('แนวทาง', 'เป็น PHP server-rendered application: browser ขอหน้าและ action ผ่าน index.php, logic อยู่ใน includes, view อยู่ใน pages, CSS/JavaScript อยู่ใน assets และข้อมูลอยู่ใน SQLite สำหรับ local หรือ PostgreSQL สำหรับ production.'),
('เหตุผล', 'Server rendering ลดความซับซ้อนของ frontend build system เหมาะกับโครงงานที่ต้องการความเร็วในการพัฒนาและการป้องกันสิทธิ์บนฝั่ง server เป็นหลัก.'),
('ผลลัพธ์', 'โครงสร้างอ่านง่าย มีจุดเข้าเดียว และสามารถเปลี่ยน database/storage provider โดยรักษา business flow เดิมไว้.')]),
('5. เส้นทางการพัฒนา', [
('ระยะเริ่มต้น', 'สร้าง layout หน้า public, ระบบสมัครและเข้าสู่ระบบ, database schema และบริการตัวอย่าง เพื่อยืนยันว่า marketplace เดินทางครบตั้งแต่ค้นหาถึงคำสั่งซื้อ.'),
('ระยะขยาย', 'เพิ่มบทบาท customer/seller/admin, การส่งข้อความ, dashboard, wallet, moderation, audit log และการรองรับ dark mode.'),
('ระยะเตรียม production', 'เพิ่ม PostgreSQL migration, Stripe webhook, S3 driver, outbox email, backup/restore, health check, reconciliation และ CI quality gate.')]),
('6. เครื่องมือและภาษา', [
('PHP 8', 'ใช้เป็น backend และ template renderer เพราะเหมาะกับ HTML forms, session, PDO และการวาง logic ฝั่ง server ในโปรเจกต์เดียว.'),
('HTML/CSS/JavaScript', 'HTML ทำโครงหน้า, CSS ทำ responsive layout/light-dark theme และ JavaScript ใช้ realtime sync, interaction และ transition.'),
('SQLite และ PostgreSQL', 'SQLite ลดขั้นตอนเริ่มต้นบนเครื่องพัฒนา ส่วน PostgreSQL มี concurrency, backup และความทนทานที่เหมาะกับ production.'),
('XAMPP, PHP built-in server, GitHub Actions, Stripe, Resend, S3', 'เครื่องมือเหล่านี้แยกบทบาทเป็น local runtime, automation quality, payment, email และ durable storage ตามลำดับ.')]),
('7. โครงสร้างโฟลเดอร์', [
('index.php', 'Front controller และจุดกำหนด security headers, route dispatch, health endpoint และ webhook endpoint.'),
('includes/', 'รวม config, database, auth, helpers, actions, routes, layout header/footer และ integrations เพื่อไม่ให้ business logic กระจาย.'),
('pages/', 'รวม view ของ home, auth, app workspace และ maintenance. แนวทางนี้รักษา template ให้แยกจาก infrastructure.'),
('assets/, scripts/, storage/', 'assets คือไฟล์ client, scripts คือคำสั่งดูแลระบบ, storage คือ database/upload/backup ที่ต้องไม่เผยแพร่ต่อสาธารณะ.')]),
('8. Routing และการควบคุมสิทธิ์', [
('Front controller', 'ทุก request ผ่าน index.php แล้วเลือก page จาก route whitelist แทนการ include ไฟล์ตาม input ผู้ใช้โดยตรง.'),
('Public/Auth/App layout', 'หน้า public ใช้ header/footer, หน้า auth ใช้ layout กระชับ, หน้าที่ล็อกอินใช้ app-header/app-footer เพื่อให้ navigation สอดคล้องกับบริบท.'),
('Authorization', 'server ตรวจ session, role และ capability ก่อนทำ action เสมอ เหตุผลคือการซ่อนปุ่มใน UI ไม่ใช่การป้องกันความปลอดภัย.')]),
('9. ระบบบัญชีและตัวตน', [
('สมัครสมาชิก', 'ตรวจ name/email/password และกำหนดบทบาทเริ่มต้นที่ปลอดภัย. Admin ไม่สามารถสมัครจาก public form เพื่อกันการยกระดับสิทธิ์.'),
('เข้าสู่ระบบ', 'ใช้ password_hash/password_verify, session token และ rate limit. รหัสผ่านไม่ถูกเก็บแบบ plain text.'),
('MFA และ reset password', 'TOTP MFA ลดความเสี่ยงหากรหัสผ่านรั่ว ส่วน reset token มีอายุและใช้ครั้งเดียวเพื่อจำกัดการนำลิงก์กลับมาใช้ซ้ำ.')]),
('10. บทบาทและ capability', [
('Customer', 'ค้นหา บันทึก จ้างงาน ติดตามคำสั่งซื้อ ส่งข้อความ รับงาน และรีวิว.'),
('Seller', 'จัดการโปรไฟล์ สร้างบริการ กำหนดราคา/เวลา ส่งงาน รับ revision วิเคราะห์รายได้ และขอ payout.'),
('Admin', 'มีบทบาทย่อย เช่น support, moderation, finance, analyst และ owner เพื่อยึดหลัก least privilege: ให้สิทธิ์เท่าที่หน้าที่จำเป็น.'),
('เหตุผล', 'การแยก capability ดีกว่าใช้ admin แบบกว้างเพียงบทบาทเดียว เพราะลดผลกระทบหากบัญชีหนึ่งถูกใช้ผิดวัตถุประสงค์.')]),
('11. หน้า public และการค้นหาบริการ', [
('Home', 'ทำหน้าที่สื่อสารคุณค่า แสดงทางลัด และ activity overview. เป้าหมายคือช่วยผู้ใช้ใหม่เข้าใจระบบก่อนต้องตัดสินใจ.'),
('Services', 'รองรับ filter ตามหมวดและการค้นหา เพื่อลดภาระการเลื่อนดูรายการจำนวนมาก.'),
('Service detail', 'รวมคำอธิบาย ราคา เวลา delivery ความสามารถผู้ขาย และ CTA สั่งงาน เพื่อเปลี่ยนความสนใจเป็นการตัดสินใจที่มีข้อมูล.')]),
('12. UX/UI และ accessibility', [
('แนวทาง', 'ใช้ hierarchy ของ typographic scale, card, empty state และ status token เพื่อให้ข้อมูลธุรกรรมอ่านง่ายกว่าหน้าตกแต่ง בלבד.'),
('Dark mode', 'กำหนดธีมระดับ body และ CSS variables/selector เพื่อให้หน้าจอ workspace ใช้โทนสอดคล้องกัน. ต้องตรวจทุกหน้าเพราะสี hard-code มักเป็นต้นเหตุของพื้นขาวหลงเหลือ.'),
('Accessibility', 'มี skip link, label สำหรับ form, semantic heading และให้ preference reduced-motion สามารถลด animation ได้.')]),
('13. Motion และ GSAP', [
('เหตุผล', 'transition ที่นุ่มช่วยทำให้การย้ายบริบทระหว่างหน้ารู้สึกต่อเนื่อง แต่ไม่ควรขัดขวางการใช้งานหรือทำให้เว็บช้า.'),
('การทำงาน', 'motion.js สร้าง curtain และทำ enter/exit transition. โหลด GSAP จากไฟล์ใน assets/vendor เพื่อลดการพึ่งพา CDN.'),
('Fallback', 'หาก GSAP ไม่พร้อม ระบบใช้ Web Animations API แทน และหยุด motion เมื่อผู้ใช้เปิด prefers-reduced-motion. นี่คือ progressive enhancement ไม่ใช่ dependency ที่ทำให้เว็บไซต์ใช้ไม่ได้.')]),
('14. Realtime และการแจ้งเตือน', [
('Server-Sent Events', 'endpoint stream ส่ง unread messages, notifications, wallet และ order version ทำให้หน้าไม่ต้อง refresh เพื่อเห็นการเปลี่ยนแปลง.'),
('Polling fallback', 'assets/js/app.js สลับไป polling หาก EventSource ใช้ไม่ได้หรือ stream หลุด. เหตุผลคือรองรับ browser/network ที่หลากหลาย.'),
('ข้อควรระวัง', 'ต้องจำกัดการเชื่อมต่อ, ทำ reconnect backoff และตรวจ authorization ของ stream เพราะข้อมูล realtime เป็นข้อมูลเฉพาะบัญชี.')]),
('15. Workflow: ค้นหาและสั่งงาน', [
('1. Discover', 'ลูกค้าเลือกหมวด ค้นหาบริการ และเปิดรายละเอียดเพื่อประเมินความเหมาะสม.'),
('2. Checkout', 'ระบบคำนวณ subtotal, coupon และ total ใน integer satang แทน float เพื่อลดข้อผิดพลาดทศนิยมของเงิน.'),
('3. Create order', 'เมื่อยืนยันการชำระเงินหรือเงื่อนไข wallet ผ่าน ระบบสร้างคำสั่งซื้อและ event ที่ย้อนตรวจได้.'),
('เหตุผล', 'แยกการค้นหาออกจากการสั่งซื้อ และยืนยันยอดเงินฝั่ง server เพื่อไม่เชื่อข้อมูลราคา/ส่วนลดจาก browser.')]),
('16. Workflow: วงจรคำสั่งซื้อ', [
('สถานะ', 'pending, in_progress, review, completed และ cancelled แสดง lifecycle ที่ผู้ซื้อและผู้ขายเห็นร่วมกัน.'),
('การส่งมอบ', 'Seller ส่งงาน, customer ขอ revision หรือ accept. การเปลี่ยนสถานะบันทึก order event เพื่อ trace เหตุการณ์.'),
('ข้อพิพาทและ refund', 'เมื่อเกิดความขัดแย้ง admin ใช้หลักฐานจาก order, messages และ ledger ก่อนสร้างรายการชดเชย แทนการแก้ตัวเลขย้อนหลัง.')]),
('17. Workflow: ข้อความและไฟล์', [
('Project-linked chat', 'ข้อความถูกผูกกับ order เพื่อลดการสนทนาหลุดบริบทและทำให้ admin ตรวจสอบได้เมื่อเกิด dispute.'),
('Uploads', 'รองรับ image, PDF และ text attachment พร้อมตรวจชนิดไฟล์และเส้นทางเก็บแบบ private.'),
('เหตุผล', 'ไฟล์แนบเป็นข้อมูลอ่อนไหวและอาจเป็นช่องทางโจมตี จึงไม่ควรเสิร์ฟจาก public directory โดยไม่มีสิทธิ์ตรวจสอบ.')]),
('18. Workflow: seller และรายได้', [
('Service CRUD', 'Seller สร้างและแก้ไขบริการ พร้อมราคา description thumbnail และเงื่อนไขส่งมอบ.'),
('Moderation versioning', 'การเปลี่ยนบริการสำคัญควรผ่านการควบคุม เพื่อไม่ให้รายการที่เคยเชื่อถือได้เปลี่ยนเป็นเนื้อหาหลอกลวงหลังอนุมัติ.'),
('Payout', 'แยกรายได้ออกจากยอดเงินผู้ใช้และมี payout request เพื่อให้ finance review ก่อนเงินออกจากแพลตฟอร์ม.')]),
('19. Workflow: admin และการดูแลระบบ', [
('Moderation', 'admin จัดการผู้ใช้ บริการ รายงาน และข้อความ audit เพื่อรักษามาตรฐาน marketplace.'),
('Finance', 'admin ตรวจ reconciliation, refund, payout และ ledger. ความรับผิดชอบนี้ควรอยู่ใน role finance ที่จำกัด.'),
('Audit', 'security log และ request ID ช่วยตามรอยปัญหาโดยไม่จำเป็นต้องแสดง error เชิงลึกต่อผู้ใช้งาน.')]),
('20. ฐานข้อมูลและโมเดลข้อมูล', [
('แกนความสัมพันธ์', 'users เชื่อม roles, services เชื่อม seller/category, orders เชื่อม customer/seller/service, messages/reviews/payments เชื่อม order.'),
('เหตุผล', 'การแยกตารางตาม entity ทำให้ constraint, query และ audit ชัดกว่าการยัดข้อมูลหลายชนิดในตารางเดียว.'),
('สถานะปัจจุบัน', 'database ใช้ storage/workconnect.sqlite สำหรับ local. ฐานข้อมูลนี้มีบริการ catalog 43 รายการและยังไม่มี order/payment/message จริง ณ วันที่ตรวจ.')]),
('21. เงิน, wallet และ ledger', [
('Integer satang', 'เก็บจำนวนเงินเป็นจำนวนเต็มหน่วยสตางค์ เพราะ float เช่น 0.1 + 0.2 ไม่ควรถูกใช้ตัดสินยอดเงินจริง.'),
('Double-entry ledger', 'ทุก movement ที่มีผลต่อเงินควรสร้าง debit/credit pair และมี reference unique เพื่อให้ยอดตรวจสอบย้อนหลังได้.'),
('Idempotency', 'provider event เดิมที่ส่งซ้ำต้องไม่เพิ่มยอดซ้ำ. จึงเก็บ event/reference และตรวจซ้ำก่อนบันทึกการเงิน.')]),
('22. Stripe PromptPay และ webhook', [
('Stripe-hosted checkout', 'การส่งผู้ใช้ไปหน้าชำระเงินของ Stripe ลดขอบเขตที่เว็บต้องแตะข้อมูลการชำระเงินโดยตรง.'),
('Webhook verification', 'สถานะเงินจริงต้องยืนยันจาก webhook signature ไม่ใช่จาก redirect กลับของ browser ซึ่งปลอมได้.'),
('สถานะปัจจุบัน', 'ระบบตั้งใจปิดการเติมเงินจริงหากไม่มี STRIPE_SECRET_KEY และ STRIPE_WEBHOOK_SECRET ที่ถูกต้อง. นี่เป็นพฤติกรรมปลอดภัย ไม่ใช่ bug.')]),
('23. Storage, email และงานเบื้องหลัง', [
('Private S3-compatible storage', 'ใช้ storage ภายนอกสำหรับ upload ใน production เพราะ filesystem ของ free host มักหายหลัง redeploy.'),
('Resend outbox', 'บันทึกข้อความอีเมลลง outbox ก่อน แล้ว worker ส่งซ้ำได้. แนวทางนี้ไม่ทำให้ request ของผู้ใช้ล้มเมื่อ provider email ช้าหรือขัดข้อง.'),
('Cron', 'process-outbox, backup-db และ reconcile-finance ต้องรันตามเวลาและต้องมีสถานะล่าสุดเพื่อเตือนเมื่อค้าง.')]),
('24. ความปลอดภัยที่ทำแล้ว', [
('Application security', 'ใช้ CSRF token ทุก POST, PDO prepared statements, output escaping, session cookie HttpOnly/SameSite, rate limit, suspended-account handling และ upload validation.'),
('Security headers', 'ตั้ง CSP, X-Content-Type-Options, X-Frame-Options, Referrer-Policy และ Permissions-Policy เพื่อจำกัด resource/iframe/feature ที่ไม่จำเป็น.'),
('Identity security', 'password hashing, reset token, MFA และ audit log ร่วมกันลดโอกาส account takeover และช่วยสืบเหตุการณ์.')]),
('25. ความปลอดภัยที่ยังต้องทำก่อนเปิดจริง', [
('Secrets', 'ไม่ควรเก็บหรือแชร์ Stripe/Resend/S3 keys ใน source code. key ที่เคยส่งผ่านแชตหรือหลุดต้อง rotate ก่อน deploy.'),
('Production configuration', 'ต้องเป็น APP_ENV=production, APP_URL HTTPS, PostgreSQL, S3, Resend, Stripe webhook และ encryption key ใหม่.'),
('Admin hardening', 'active admin ทุกคนต้องเปิด MFA, แยก owner ออกจาก finance/support, ใช้ strong password และมีขั้นตอน revoke session เมื่อสงสัยว่ารั่ว.')]),
('26. การสำรองและกู้คืน', [
('Backup', 'scripts/backup-db.sh สร้าง backup ตรวจ integrity และ SHA-256 checksum. checksum ป้องกันการกู้ไฟล์ที่เสียโดยไม่รู้ตัว.'),
('Offsite', 'backup ที่อยู่เครื่องเดียวกับเว็บไม่ใช่ disaster recovery เพราะเครื่องหายหรือบัญชีถูกยึดแล้วสูญพร้อมกัน. จึงต้องเก็บ private bucket ภายนอก.'),
('Restore', 'ก่อน restore ต้องเข้า maintenance, ทำ safety backup, ตรวจ checksum, migrate, reconcile และ smoke test ก่อนเปิดระบบ.')]),
('27. Monitoring และ incident response', [
('Health endpoint', 'health-live ตรวจ process ตอบได้ ส่วน health-ready ตรวจ dependency ที่พร้อมรับงาน. ใช้ให้ load balancer และ monitoring แยกสาเหตุได้.'),
('สิ่งที่แจ้งเตือน', 'readiness fail, webhook retry, stale processing payment, outbox fail, reconciliation fail, backup stale, rate-limit ผิดปกติ และ disk/latency.'),
('Incident flow', 'หยุดความเสียหายด้วย maintenance, เก็บหลักฐาน, rotate credential, reconcile ledger, แจ้งผู้ได้รับผลกระทบ และบันทึก root cause เพื่อป้องกันซ้ำ.')]),
('28. Testing และ CI', [
('ระดับทดสอบ', 'เริ่มจาก php -l สำหรับ syntax, smoke test สำหรับ flow หลัก, role-route test เพื่อกันสิทธิ์ข้ามบทบาท, lifecycle/payment/reset/realtime/dark-mode regression test.'),
('GitHub Actions', 'workflow quality.yml รันบน push/pull request เพื่อไม่ให้ regression ถูก merge ง่าย ๆ. CI ใช้ test credential/local SQLite ไม่ใช้ secret จริง.'),
('หลักคิด', 'ทดสอบต้องพิสูจน์พฤติกรรมสำคัญ ไม่ใช่แค่หน้าโหลดได้. โดยเฉพาะ order state, financial idempotency และ authorization.')]),
('29. ผลตรวจสถานะล่าสุด', [
('ผ่าน', 'PHP syntax ของไฟล์ที่ตรวจผ่าน. โครงสร้างมี backup หลายชุด และฐานข้อมูลหลักใน storage มีอยู่.'),
('ยังไม่ผ่าน production check', 'ยังไม่มี production configuration สำหรับ HTTPS, PostgreSQL, Stripe live webhook, Resend, S3 และ offsite backup. รวมถึง outbox/reconciliation/backup ถูกระบุว่า stale.'),
('ข้อจำกัดการตรวจ UI', 'local server ที่พอร์ต 8093 ไม่คงอยู่ใน session ตรวจล่าสุด จึงต้องทำให้ Apache/XAMPP หรือ dev server ทำงานเสถียรก่อน visual regression test รอบถัดไป.')]),
('30. แผนขึ้นออนไลน์อย่างรับผิดชอบ', [
('Phase A: Stabilize', 'ทำ local runtime และ smoke test ให้เสถียร, ตรวจทุกหน้า light/dark, ปิด demo และตรวจ migration backup.'),
('Phase B: Staging', 'สร้าง PostgreSQL, S3 private bucket, Resend sandbox, Stripe test mode, domain HTTPS และ cron jobs. ทดสอบเส้นทางครบใน staging.'),
('Phase C: Production', 'rotate secrets, enable MFA, import data, run production-check/reconcile/check-operations, ตั้ง monitoring และทำ rollback drill.'),
('เหตุผล', 'การแยก phase ลดความเสี่ยงจากการเปิดเงินจริงบนระบบที่ยังไม่ตรวจ dependency และกระบวนการกู้คืน.')]),
('31. คุณค่าที่นำเสนอในพอร์ต', [
('Full-stack ownership', 'โครงการครอบคลุม product thinking, UI, backend, database, security, payments, operations และ testing ไม่ได้หยุดที่หน้าเว็บ.'),
('Business-aware engineering', 'การเลือก integer money, ledger, webhook verification, role capability และ reconciliation แสดงการออกแบบโดยคำนึงถึงผลกระทบทางธุรกิจ.'),
('Responsible delivery', 'เอกสารระบุทั้งสิ่งที่ทำแล้วและสิ่งที่ยังไม่พร้อม production อย่างโปร่งใส ซึ่งเป็นทักษะสำคัญของนักพัฒนามืออาชีพ.')]),
('32. บทสรุปและ checklist', [
('สรุป', 'WorkConnect มีแกน marketplace ที่ครอบคลุมและการวางรากฐาน production ที่ดี แต่ ณ ปัจจุบันยังเป็น local/development environment ไม่ควรรับเงินจริงหรือข้อมูลจริงจำนวนมาก.'),
('ก่อนส่งพอร์ต', 'แนบภาพหน้าจอ Home, Services, Dashboard, Seller service editor, Admin console และ architecture diagram จากระบบที่รันได้จริง.'),
('ก่อนเปิดใช้งานจริง', 'ยืนยัน HTTPS, PostgreSQL, S3, Resend, Stripe webhook, MFA, backups offsite, cron health, reconciliation, monitoring และ security review.'),
('แหล่งข้อมูล', 'README.md, WORKCONNECT_STRUCTURE.md, OPERATIONS.md, includes/database.php, index.php, scripts/production-check.php และผลตรวจ workspace วันที่ 5 กันยายน 2026.')])
]

def footer(canvas, doc):
    canvas.saveState()
    canvas.setStrokeColor(colors.HexColor('#D0D5DD'))
    canvas.line(2*cm, 1.35*cm, A4[0]-2*cm, 1.35*cm)
    canvas.setFont('Thai', 9)
    canvas.setFillColor(colors.HexColor('#667085'))
    canvas.drawString(2*cm, .85*cm, 'WorkConnect - รายงานสรุปโครงการฉบับสมบูรณ์')
    canvas.drawRightString(A4[0]-2*cm, .85*cm, f'หน้า {doc.page}')
    canvas.restoreState()

story = []
for index, (title, sections) in enumerate(pages, 1):
    if index == 1:
        story += [Spacer(1, 4.2*cm), Paragraph(sections[0][0], styles['ThaiTitle']), Paragraph(sections[0][1], styles['ThaiSubtitle']), Spacer(1, 1.0*cm)]
        for heading, text in sections[1:]:
            story += [Paragraph(heading, styles['ThaiH2']), Paragraph(text, styles['ThaiBody'])]
        story += [Spacer(1, 2*cm), Paragraph('จัดทำเพื่อใช้เป็น Portfolio, Technical Case Study และคู่มือส่งต่อระบบ', styles['ThaiSubtitle'])]
    else:
        story += [Paragraph(f'{index}. {title}', styles['ThaiH1'])]
        for heading, text in sections:
            story += [Paragraph(heading, styles['ThaiH2']), Paragraph(text, styles['ThaiBody'])]
        story += [Spacer(1, .4*cm), Paragraph('เหตุผลเชิงออกแบบ: การตัดสินใจในบทนี้มุ่งให้ระบบตรวจสอบได้ ปลอดภัยขึ้น และขยายต่อได้ โดยยังรักษาความเรียบง่ายของการพัฒนาในระยะเริ่มต้น.', styles['ThaiCallout'])]
    if index < len(pages): story.append(PageBreak())

OUT.parent.mkdir(parents=True, exist_ok=True)
doc = SimpleDocTemplate(str(OUT), pagesize=A4, rightMargin=2*cm, leftMargin=2*cm, topMargin=2*cm, bottomMargin=2*cm, title='WorkConnect Complete Project Report')
doc.build(story, onFirstPage=footer, onLaterPages=footer)
print(OUT)
