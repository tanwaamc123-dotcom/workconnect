<?php
$demoAvailable=demo_login_enabled();
$demoInstalled=demo_is_installed();
$demoServiceCount=(int)scalar("SELECT COUNT(*) FROM services JOIN users ON users.id=services.seller_id WHERE services.is_demo=1 AND services.status='active' AND users.is_demo=1 AND users.status='active'");
$demoQuarter=fetch_one("SELECT meta_value FROM schema_meta WHERE meta_key='demo_quarter_v1'");
?>
<section id="demo-workspace" class="settings-card wide">
    <h2><?= e($lang==='th'?'เดโม · ทดลองใช้งาน':'Demo workspace') ?></h2>
    <p><?= e($lang==='th'?'ทดลองซื้อบริการ สร้างบริการ ส่งงาน รีวิว เติมเงิน และแจ้งปัญหา ด้วยบัญชีและเงินจำลอง':'Try purchasing, creating services, deliveries, reviews, wallet top ups and support with demo accounts and funds.') ?></p>
    <?php if (!$demoAvailable): ?>
        <p><?= e($lang==='th'?'เปิดใช้ได้เมื่อระบบใช้โหมดชำระเงินเดโมในสภาพแวดล้อมทดลอง':'Available in a non-production environment with demo payments enabled.') ?></p>
    <?php else: ?>
        <?php if ($demoInstalled): ?>
        <div class="row-actions">
            <form method="post"><?php post_fields('demo_login','?page=login'); ?><input type="hidden" name="demo_role" value="customer"><button class="button button-light" type="submit"><?= e($lang==='th'?'ทดลองซื้อ · ลูกค้า':'Try as customer') ?></button></form>
            <form method="post"><?php post_fields('demo_login','?page=login'); ?><input type="hidden" name="demo_role" value="seller"><button class="button button-light" type="submit"><?= e($lang==='th'?'ทดลองสร้างบริการ · ผู้ขาย':'Try as seller') ?></button></form>
            <form method="post"><?php post_fields('demo_login','?page=login'); ?><input type="hidden" name="demo_role" value="admin"><button class="button button-light" type="submit"><?= e($lang==='th'?'ทดลองจัดการ · แอดมิน':'Try as admin') ?></button></form>
        </div>
        <p><?= e($lang==='th'?'สลับเข้าบัญชีทดลองตามบทบาท ลูกค้าเติมเงินได้จากหน้ากระเป๋าเงิน ผู้ขายสร้างบริการและส่งให้แอดมินอนุมัติได้':'Switch into a demo role. Customers can add demo funds; sellers can create services and submit them for approval.') ?></p>
        <?php endif; ?>
        <?php if (demo_simulation_allowed($user) && admin_can($user,'system.manage')): ?>
            <?php if (!$demoInstalled): ?>
            <form method="post"><?php post_fields('install_demo','?page=admin-settings#demo-workspace'); ?><button class="button button-dark" type="submit"><?= e($lang==='th'?'เตรียมบัญชีและบริการเดโม':'Install demo workspace') ?></button></form>
            <?php else: ?>
            <?php if ($demoServiceCount===0): ?><p><?= e($lang==='th'?'ยังไม่มีบริการเดโมที่พร้อมใช้งาน เมื่อกดจำลอง ระบบจะเตรียมบริการทดลอง 4 รายการแยกจากบริการจริงให้อัตโนมัติ':'No demo services are ready. Simulation will create four separate demo services automatically.') ?></p><?php endif; ?>
            <h3><?= e($lang==='th'?'จำลองเว็บไซต์ที่ใช้งานมา 3 เดือน':'Simulate three months of activity') ?></h3>
            <p><?= e($lang==='th'?'สร้าง 90 คำสั่งซื้อกระจายย้อนหลัง 90 วัน ทั้งงานสำเร็จ งานกำลังทำ ยกเลิกและคืนเงิน พร้อมการส่งงาน สนทนา รีวิว แจ้งเตือน และแจ้งปัญหา เพื่อดูยอดขายและรายงานที่เชื่อมกัน':'Create 90 orders across 90 days: completed, active and refunded orders, deliveries, messages, reviews, notifications and support cases feeding dashboards and reports.') ?></p>
            <?php if ($demoQuarter): ?><p class="status active"><?= e($lang==='th'?'สร้างประวัติแล้ว · ':'History generated · ') ?><?= e(display_datetime($demoQuarter['meta_value'])) ?></p><?php endif; ?>
            <form method="post"><?php post_fields('simulate_demo_quarter','?page=admin-settings#demo-workspace'); ?><button class="button button-dark" type="submit" <?= $demoQuarter?'disabled':'' ?>><?= e($lang==='th'?'จำลองการใช้งาน 3 เดือน':'Generate three months of activity') ?></button></form>
            <div class="row-actions"><a class="button button-light" href="?page=admin-control"><?= e($lang==='th'?'ดูภาพรวม':'Dashboard') ?></a><a class="button button-light" href="?page=admin-reports"><?= e($lang==='th'?'ดูรายงาน':'Reports') ?></a><a class="button button-light" href="?page=admin-disputes"><?= e($lang==='th'?'ดูปัญหาที่แจ้ง':'Support cases') ?></a></div>
            <?php endif; ?>
        <?php elseif ($user['role']==='admin'): ?>
            <p><?= e($lang==='th'?'เจ้าของระบบเปิดโหมดเดโมได้ในหมวดการใช้งาน แล้วจึงเตรียมข้อมูลและจำลองประวัติ':'The owner can enable demo mode in Marketplace settings to install and simulate demo activity.') ?></p>
        <?php endif; ?>
    <?php endif; ?>
</section>
