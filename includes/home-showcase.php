<div class="wc-story-bridge" aria-hidden="true"><i></i><i></i></div>
<div class="wc-discover-track" data-discover-track>
    <div class="wc-discover-stage">
        <div class="wc-discover-glow" aria-hidden="true"></div>
        <div class="wc-discover-heading">
            <span class="wc-eyebrow">MADE FOR YOUR NEXT IDEA</span>
            <h2><?= e($storyText('ทุกไอเดีย มีพื้นที่ให้เติบโต', 'Every idea deserves a place to grow.')) ?></h2>
            <p><?= e($storyText('เว็บไซต์ แบรนด์ คอนเทนต์ และเอกสาร — เริ่มจากสิ่งที่คุณอยากสร้าง', 'Websites, brands, content and documents. Start with what you want to create.')) ?></p>
        </div>
        <div class="wc-discover-gallery">
            <?php foreach ([['web','Website & App','เว็บไซต์ที่พร้อมไปต่อ','Build your next website','Website & App'],['brand','Brand & Identity','ทำให้แบรนด์เป็นที่จดจำ','Make your brand memorable','Graphic Design'],['motion','Video & Motion','เล่าเรื่องให้คนหยุดดู','Tell a story worth watching','Media Production']] as $i => $work): ?>
            <a class="wc-discover-work" data-discover-work="<?= $i ?>" href="?page=<?= e($storyServices) ?>&amp;category=<?= urlencode($work[4]) ?>">
                <div class="wc-discover-work-top"><span>0<?= $i + 1 ?> / WORKCONNECT</span><span>↗</span></div>
                <div class="wc-work-art wc-work-art-<?= e($work[0]) ?>" aria-hidden="true">
                    <?php if ($i === 0): ?>
                    <div class="wc-art-browser"><div class="wc-art-nav"><b>Forma.</b><span>Studio &nbsp; Work &nbsp; Contact</span><i>↗</i></div><div class="wc-art-site"><span>DESIGN FOR WHAT'S NEXT</span><strong>Make<br>your mark.</strong><div class="wc-art-sphere"></div><small>Ideas into experiences. <b>↗</b></small></div></div><div class="wc-art-phone"><b>Forma.</b><span>Make<br>your<br>mark.</span><i></i></div>
                    <?php elseif ($i === 1): ?>
                    <div class="wc-art-brandcard"><small>FORM / STUDIO</small><strong>f.</strong><span>Thoughtfully made.</span></div><div class="wc-art-brandlabel"><b>forma</b><span>CREATE WITH INTENTION.</span></div><div class="wc-art-swatches"><i></i><i></i><i></i><i></i></div>
                    <?php else: ?>
                    <div class="wc-art-film"><span>FRAME / 001</span><div class="wc-art-sunset"></div><b>▶</b><small>MAKE SOMETHING<br>WORTH WATCHING.</small></div><div class="wc-art-timeline"><span>00:12 / 00:30</span><div><i></i><i></i><i></i><i></i><i></i></div><b></b></div>
                    <?php endif; ?>
                </div>
                <div class="wc-discover-work-copy"><span><?= e($work[1]) ?></span><h3><?= e($storyText($work[2], $work[3])) ?></h3></div>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="wc-discover-caption"><span><?= e($storyText('เลือกสิ่งที่อยากสร้าง แล้วค้นหาคนที่ใช่', 'Choose your next creation. Find your next collaborator.')) ?></span><a href="?page=<?= e($storyServices) ?>"><?= e($storyText('สำรวจทุกบริการ', 'Explore all services')) ?> ↗</a></div>
    </div>
</div>
<section class="wc-showcase" aria-labelledby="wc-showcase-title">
    <div class="wc-showcase-heading" data-showcase-reveal><span class="wc-eyebrow">LESS FRICTION. MORE CREATION.</span><h2 id="wc-showcase-title"><?= e($storyText('ทุกขั้นตอน เชื่อมถึงกัน', 'Everything you need. Connected.')) ?></h2><p><?= e($storyText('จากการเลือกบริการ ไปจนถึงการส่งงาน ดูแลโปรเจกต์ได้ในพื้นที่เดียว', 'From discovering a service to receiving your work, keep your project in one place.')) ?></p></div>
    <div class="wc-showcase-grid">
        <article class="wc-feature wc-feature-chat" data-showcase-reveal>
            <div class="wc-feature-copy"><span>01 / COLLABORATE</span><h3><?= e($storyText('คุยให้เข้าใจ สร้างไปด้วยกัน', 'A shared idea starts with a conversation.')) ?></h3><p><?= e($storyText('พูดคุยรายละเอียดและส่งไฟล์ในบทสนทนาของโปรเจกต์', 'Discuss the details and share files in your project conversation.')) ?></p></div>
            <div class="wc-feature-conversation" aria-hidden="true"><div class="wc-feature-person"><i>W</i><div><strong>WorkConnect Studio</strong><span><?= e($storyText('พื้นที่ร่วมงานของคุณ', 'Your collaboration space')) ?></span></div><b>•••</b></div><div class="wc-bubble"><?= e($storyText('อยากได้เว็บที่เรียบ แต่มีเอกลักษณ์ ✨', 'A clean website, with a personality ✨')) ?></div><div class="wc-bubble wc-bubble-reply"><?= e($storyText('ได้เลย ส่งไอเดียที่ชอบมาได้เลยนะ', 'Absolutely. Share what inspires you.')) ?></div><div class="wc-feature-file"><i>↗</i><div><strong>creative-brief.pdf</strong><span><?= e($storyText('รายละเอียดสำหรับเริ่มงาน', 'Your starting point')) ?></span></div><b>↓</b></div><div class="wc-feature-input"><?= e($storyText('สร้างสิ่งดี ๆ ด้วยกัน…', 'Create something together…')) ?><span>↑</span></div></div>
        </article>
        <article class="wc-feature wc-feature-progress" data-showcase-reveal>
            <div class="wc-feature-copy"><span>02 / STAY IN THE LOOP</span><h3><?= e($storyText('รู้ว่างาน ไปถึงไหนแล้ว', 'See your idea taking shape.')) ?></h3><p><?= e($storyText('ติดตามสถานะโปรเจกต์และตรวจผลงานก่อนปิดงาน', 'Follow project status and review the result before completion.')) ?></p></div>
            <div class="wc-feature-project" aria-hidden="true"><div><span>PROJECT / 0248</span><b>↗</b></div><h4><?= e($storyText('เว็บไซต์ใหม่ของคุณ', 'Your next website')) ?></h4><div class="wc-feature-percent"><strong>72<span>%</span></strong><small><?= e($storyText('กำลังสร้างผลงาน', 'Creating together')) ?></small></div><div class="wc-feature-meter"><i></i></div><div class="wc-feature-milestones"><span class="done">✓ <?= e($storyText('รายละเอียด', 'Brief')) ?></span><span class="current">◉ <?= e($storyText('สร้างงาน', 'Create')) ?></span><span>○ <?= e($storyText('ตรวจงาน', 'Review')) ?></span></div></div>
        </article>
        <article class="wc-feature wc-feature-delivery" data-showcase-reveal><div class="wc-feature-delivery-art" aria-hidden="true"><div class="wc-delivery-orbit"></div><span>✓</span><div class="wc-delivery-file">final-design.zip <b>↓</b></div></div><div class="wc-feature-copy"><span>03 / BRING IT TO LIFE</span><h3><?= e($storyText('จากไอเดีย เป็นผลงานของคุณ', 'Your idea. Ready for the world.')) ?></h3><p><?= e($storyText('รับผลงาน ตรวจรายละเอียด และจบโปรเจกต์อย่างเป็นขั้นตอน', 'Receive your work, review the details and complete your project.')) ?></p><a href="?page=<?= e($storyServices) ?>"><?= e($storyText('เริ่มโปรเจกต์ของคุณ', 'Start your next project')) ?> ↗</a></div></article>
    </div>
    <div class="wc-showcase-end" data-showcase-reveal><span class="wc-eyebrow">YOUR NEXT CHAPTER</span><h2><?= e($storyText('ไอเดียต่อไป อาจเป็นของคุณ', 'The next great idea could be yours.')) ?></h2><div><a class="wc-showcase-primary" href="?page=<?= e($storyServices) ?>"><?= e($storyText('ค้นหาคนที่ใช่', 'Find your expert')) ?> ↗</a><a href="?page=register"><?= e($storyText('นำความสามารถของคุณมาร่วมสร้าง', 'Bring your skills to WorkConnect')) ?> →</a></div></div>
</section>
