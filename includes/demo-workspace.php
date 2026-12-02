<?php

declare(strict_types=1);

function demo_simulation_allowed(?array $member = null): bool
{
    return demo_management_allowed($member) && demo_login_enabled();
}

/** Seed a single, atomic 90-day dataset; every participant and service is a demo record. */
function simulate_demo_quarter(): bool
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $claim = $pdo->prepare("INSERT INTO schema_meta (meta_key,meta_value) VALUES ('demo_quarter_v1',?) ON CONFLICT(meta_key) DO NOTHING");
        $claim->execute([gmdate('Y-m-d H:i:s')]);
        if ($claim->rowCount() !== 1) {
            $pdo->rollBack();
            return false;
        }
        $customers = fetch_all("SELECT users.id FROM users JOIN roles ON roles.id=users.role_id WHERE users.is_demo=1 AND users.status='active' AND roles.name='customer' ORDER BY users.id");
        $services = fetch_all("SELECT services.* FROM services JOIN users ON users.id=services.seller_id WHERE services.is_demo=1 AND services.status='active' AND users.is_demo=1 AND users.status='active' ORDER BY services.id");
        if (!$customers) throw new PublicRuntimeException('ไม่พบบัญชีลูกค้าเดโมที่ใช้งานได้ กรุณาเตรียมบัญชีเดโมก่อน');
        if (!$services) {
            $seller=fetch_one("SELECT users.id FROM users JOIN roles ON roles.id=users.role_id WHERE users.is_demo=1 AND users.status='active' AND roles.name='seller' ORDER BY users.id LIMIT 1");
            $category=fetch_one('SELECT id FROM categories ORDER BY id LIMIT 1');
            if (!$seller || !$category) throw new PublicRuntimeException('ไม่พบบัญชีผู้ขายเดโมหรือหมวดบริการสำหรับทดลอง');
            $insert=$pdo->prepare("INSERT INTO services (seller_id,category_id,title,description,price,price_satang,delivery_days,features,thumbnail,status,is_demo) VALUES (?,?,?,?,?,?,?,?,'website','active',1)");
            foreach ([['ออกแบบเว็บไซต์ทดลอง',1500,7],['ออกแบบโลโก้ทดลอง',900,3],['ตัดต่อวิดีโอทดลอง',1200,4],['จัดทำเอกสารทดลอง',700,2]] as [$title,$price,$days]) {
                $insert->execute([(int)$seller['id'],(int)$category['id'],'เดโม · '.$title,'บริการจำลองสำหรับทดลองซื้อ ส่งงาน และตรวจสอบรายงาน ใช้กับเงินเดโมเท่านั้น',$price,$price*100,$days,"ส่งงานตัวอย่าง\nทดลองแก้ไขงาน\nไม่มีการให้บริการจริง"]);
            }
            $services=fetch_all("SELECT services.* FROM services JOIN users ON users.id=services.seller_id WHERE services.is_demo=1 AND services.status='active' AND users.is_demo=1 AND users.status='active' ORDER BY services.id");
        }
        $entry = static fn(string $code, string $owner, int $id, int $amount): array => ['account_code'=>$code,'owner_type'=>$owner,'owner_id'=>$id,'amount_satang'=>$amount];
        $post = static function(string $ref, string $type, array $entries, array $meta, string $date) use ($pdo): void {
            $id = ledger_post($ref, $type, $entries, $meta);
            $pdo->prepare('UPDATE ledger_transactions SET created_at=? WHERE id=?')->execute([$date,$id]);
            $pdo->prepare('UPDATE ledger_entries SET created_at=? WHERE transaction_id=?')->execute([$date,$id]);
        };
        // Fund only demo wallets. The remaining balance also supports manual trial purchases.
        foreach ($customers as $customer) {
            $cid=(int)$customer['id']; $amount=20000000; $date=gmdate('Y-m-d H:i:s',strtotime('-90 days'));
            $pdo->prepare("INSERT INTO wallet_transactions (user_id,amount,amount_satang,method,status,reference,note,is_demo,created_at,updated_at) VALUES (?,?,?,'demo','completed',?,'เงินทดลองสำหรับกิจกรรม 90 วัน',1,?,?)")->execute([$cid,$amount/100,$amount,'DEMO90-FUND-'.$cid,$date,$date]);
            $pdo->prepare('UPDATE users SET wallet_balance_satang=wallet_balance_satang+?,wallet_balance=(wallet_balance_satang+?)/100.0 WHERE id=? AND is_demo=1')->execute([$amount,$amount,$cid]);
            $post('DEMO90-FUND-'.$cid,'demo_topup',[$entry('customer_wallet','user',$cid,$amount),$entry('payment_clearing','platform',0,-$amount)],['user_id'=>$cid],$date);
        }
        for ($i=0;$i<90;$i++) {
            $service=$services[$i%count($services)]; $cid=(int)$customers[$i%count($customers)]['id']; $sid=(int)$service['seller_id'];
            $age=89-$i; $created=gmdate('Y-m-d H:i:s',strtotime('-'.$age.' days')); $done=gmdate('Y-m-d H:i:s',strtotime($created.' +2 days'));
            $status=$age>6 ? ($i%13===0?'cancelled':'completed') : ['pending','in_progress','review'][$i%3];
            $updated=in_array($status,['completed','cancelled'],true)?$done:$created;
            $total=max(10000,(int)$service['price_satang']); $fee=(int)round($total*0.1); $net=$total-$fee; $number='WC-DEMO90-'.str_pad((string)($i+1),3,'0',STR_PAD_LEFT);
            $pdo->prepare('INSERT INTO orders (order_number,customer_id,seller_id,service_id,status,requirements,subtotal,total,subtotal_satang,total_satang,fee_rate_bps,platform_fee_satang,seller_net_satang,due_at,is_demo,created_at,updated_at,accepted_at,cancellation_reason) VALUES (?,?,?,?,?,?,?,?,?,?,1000,?,?,?,1,?,?,?,?)')->execute([$number,$cid,$sid,(int)$service['id'],$status,'ข้อมูลจำลอง: ขอผลงานพร้อมไฟล์ต้นฉบับสำหรับธุรกิจตัวอย่าง',$total/100,$total/100,$total,$total,$fee,$net,gmdate('Y-m-d H:i:s',strtotime($created.' +'.(int)$service['delivery_days'].' days')),$created,$updated,$status==='completed'?$done:null,$status==='cancelled'?'ลูกค้ายกเลิกก่อนเริ่มงาน (เดโม)':'']);
            $oid=database_last_insert_id(); $meta=['order_id'=>$oid,'user_id'=>$cid];
            $pdo->prepare('UPDATE users SET wallet_balance_satang=wallet_balance_satang-?,wallet_balance=(wallet_balance_satang-?)/100.0 WHERE id=? AND is_demo=1')->execute([$total,$total,$cid]);
            $pdo->prepare("INSERT INTO payments (order_id,amount,amount_satang,method,status,transaction_ref,is_demo,paid_at) VALUES (?,?,?,'wallet',?,?,1,?)")->execute([$oid,$total/100,$total,$status==='cancelled'?'refunded':'paid','PAY-'.$number,$created]);
            $post('ORDER-'.$number,'order_charge',[$entry('customer_wallet','user',$cid,-$total),$entry('platform_escrow','order',$oid,$total)],$meta,$created);
            $pdo->prepare("INSERT INTO order_events (order_id,actor_id,event,to_status,reason,created_at) VALUES (?,?,'order_placed','pending','สั่งซื้อด้วยเงินเดโม',?)")->execute([$oid,$cid,$created]);
            if ($status==='completed') {
                $post('COMPLETE-'.$number,'order_completed',[$entry('platform_escrow','order',$oid,-$total),$entry('seller_payable','user',$sid,$net),$entry('platform_revenue','platform',0,$fee)],$meta,$done);
                $pdo->prepare('INSERT INTO reviews (order_id,customer_id,seller_id,rating,comment,is_demo,created_at) VALUES (?,?,?,?,?,1,?)')->execute([$oid,$cid,$sid,4+$i%2,'ข้อมูลจำลอง: ส่งงานครบและสื่อสารชัดเจน',$done]);
            } elseif ($status==='cancelled') {
                $post('REFUND-'.$number,'order_refund_wallet',[$entry('platform_escrow','order',$oid,-$total),$entry('customer_wallet','user',$cid,$total)],$meta,$done);
                $pdo->prepare('UPDATE users SET wallet_balance_satang=wallet_balance_satang+?,wallet_balance=(wallet_balance_satang+?)/100.0 WHERE id=? AND is_demo=1')->execute([$total,$total,$cid]);
                $pdo->prepare("INSERT INTO wallet_transactions (user_id,amount,amount_satang,method,status,reference,note,is_demo,created_at,updated_at) VALUES (?,?,?,'refund','completed',?,'คืนเงินคำสั่งซื้อเดโม',1,?,?)")->execute([$cid,$total/100,$total,'REFUND-'.$number,$done,$done]);
            }
            if ($status!=='pending' && $status!=='cancelled') {
                $pdo->prepare('INSERT INTO order_events (order_id,actor_id,event,from_status,to_status,reason,created_at) VALUES (?,?,?,?,?,?,?)')->execute([$oid,$sid,$status==='completed'?'order_accepted':'status_changed','pending',$status,'อัปเดตงานจำลอง',$updated]);
            }
            if (in_array($status,['completed','review'],true)) {
                $deliveryDate=$status==='completed'?gmdate('Y-m-d H:i:s',strtotime($created.' +1 day')):$created;
                $pdo->prepare('INSERT INTO order_deliveries (order_id,seller_id,message,status,created_at) VALUES (?,?,?,?,?)')->execute([$oid,$sid,'ข้อมูลจำลอง: ส่งงานตามขอบเขตที่ตกลง พร้อมตรวจแก้ไข',$status==='completed'?'accepted':'submitted',$deliveryDate]);
            }
            foreach ([[$cid,$sid,'ขอใช้โทนสีเรียบง่ายและเน้นข้อมูลหลัก'],[$sid,$cid,'รับทราบครับ จะส่งตัวอย่างให้ตรวจตามกำหนด']] as [$sender,$receiver,$body]) {
                $pdo->prepare('INSERT INTO messages (order_id,sender_id,receiver_id,body,is_read,is_demo,created_at) VALUES (?,?,?,?,?,1,?)')->execute([$oid,$sender,$receiver,'ข้อมูลจำลอง: '.$body,$age>6?1:0,$created]);
            }
            foreach ([$cid,$sid] as $uid) {
                $pdo->prepare('INSERT INTO notifications (user_id,type,title,body,link,is_read,is_demo,created_at) VALUES (?,\'order\',?,?,?,?,1,?)')->execute([$uid,'กิจกรรมคำสั่งซื้อเดโม',$number.' · '.status_label($status,'th'),'?page='.($uid===$cid?'orders':'seller-orders'),$age>6?1:0,$updated]);
            }
            if (($i%17===0 && $status==='completed') || ($age<6 && $status==='review')) {
                $resolved=$status==='completed';
                $pdo->prepare('INSERT INTO disputes (order_id,opened_by,against_user_id,reason,details,status,resolution,resolution_action,created_at,updated_at,resolved_at) VALUES (?,?,?,\'quality\',?,?,?,?,?,?,?)')->execute([$oid,$cid,$sid,'ข้อมูลจำลอง: ขอให้ตรวจสอบคุณภาพและขอบเขตงาน',$resolved?'resolved':'investigating',$resolved?'ผู้ขายแก้ไขงานและลูกค้ายอมรับแล้ว':'',$resolved?'release':'',$updated,$updated,$resolved?$updated:null]);
                $did=database_last_insert_id();
                $pdo->prepare('INSERT INTO dispute_evidence (dispute_id,uploaded_by,note,created_at) VALUES (?,?,?,?)')->execute([$did,$cid,'ข้อมูลจำลอง: แนบรายละเอียดจุดที่ต้องการแก้ไข',$updated]);
                $pdo->prepare("INSERT INTO order_events (order_id,actor_id,event,reason,created_at) VALUES (?,?,'dispute_opened','แจ้งปัญหาคุณภาพงาน (เดโม)',?)")->execute([$oid,$cid,$updated]);
            }
            $pdo->prepare('UPDATE services SET views=views+? WHERE id=? AND is_demo=1')->execute([12+$i%29,(int)$service['id']]);
        }
        $pdo->commit();
        return true;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $error;
    }
}

function action_simulate_demo_quarter(): never
{
    $admin=require_admin_capability('system.manage');
    if (!demo_simulation_allowed($admin)) throw new PublicRuntimeException('เปิดโหมดเดโมและโหมดเงินทดลองก่อนใช้งาน');
    $created=simulate_demo_quarter();
    flash('success',$created?'สร้างกิจกรรมเดโมย้อนหลัง 90 วันแล้ว: 90 คำสั่งซื้อ พร้อมข้อความ รีวิว และการแจ้งปัญหา':'มีประวัติจำลอง 90 วันแล้ว จึงไม่สร้างข้อมูลซ้ำ');
    redirect('?page=admin-settings#demo-workspace');
}
