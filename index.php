<?php
require_once 'config/database.php';
$sliders = $pdo->query("SELECT * FROM sliders")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
$featured_products = $pdo->query("SELECT p.*, c.name_ar as cat_ar, c.name_en as cat_en FROM products p JOIN categories c ON p.category_id = c.id WHERE p.image_path IS NOT NULL ORDER BY p.id DESC LIMIT 6")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php require_once __DIR__ . '/includes/seo.php'; render_seo('شركة السعادة للمنتجات الغذائية | مخللات وزيتون ومعجون طماطم ومربيات من دمشق ومصر', 'شركة سورية مصرية للمنتجات الغذائية: بدأنا في دمشق عام 1990 وتوسعنا إلى القاهرة عام 2014. أكثر من 200 منتج في أكثر من 35 دولة: معجون طماطم، مربيات، مخللات، زيتون، حلاوة وطحينة، بهارات وبقوليات.', 'index.php'); ?>
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"Organization","name":"شركة السعادة للمنتجات الغذائية","alternateName":"Al Saadah Food","url":"https://alsaadahfood.com/","logo":"https://alsaadahfood.com/images/ui/logo.png","foundingDate":"1990","description":"شركة سورية مصرية تأسست في دمشق عام 1990 وتوسعت إلى القاهرة عام 2014، تنتج أكثر من 200 منتج غذائي من المخللات والزيتون ومعجون الطماطم والمربيات والطحينة والحلاوة.","address":{"@type":"PostalAddress","addressLocality":"العاشر من رمضان","addressCountry":"EG"},"contactPoint":[{"@type":"ContactPoint","telephone":"+20-102-811-6220","contactType":"customer service","email":"Info@alsaadahfood.com"}]}
</script>
<link rel="icon" type="image/png" href="images/ui/logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Tajawal:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/styles.css">
<link rel="stylesheet" href="assets/css/index.css">
<link rel="stylesheet" href="assets/css/jar-background.css">
<style>.hero-slider,.hero-slider .slider-container,.hero-slider .slide{height:620px!important;min-height:0!important}</style></head>
<body>
<?php $current_page = 'home'; include 'header.php'; ?>
<main>
   <section class="hero-slider">
        <div class="slider-container" id="heroSlider">
            <?php foreach ($sliders as $index => $slide): ?>
            <div class="slide <?= $index === 0 ? 'active' : '' ?>">
                <div class="slide-bg" style="background-image: url('<?= htmlspecialchars($slide['image_path']) ?>');"></div>
                <div class="slide-overlay"></div>
                <div class="container hero-content text-center">
                    <h2>
                        <span class="lang-ar"><?= htmlspecialchars($slide['title_ar']) ?></span>
                        <span class="lang-en"><?= htmlspecialchars($slide['title_en']) ?></span>
                    </h2>
                    <p>
                        <span class="lang-ar"><?= htmlspecialchars($slide['desc_ar']) ?></span>
                        <span class="lang-en"><?= htmlspecialchars($slide['desc_en']) ?></span>
                    </p>
                    <div class="hero-buttons justify-center">
                        <a href="<?= htmlspecialchars($slide['btn_link']) ?>" class="btn btn-primary">
                            <span class="lang-ar"><?= htmlspecialchars($slide['btn_text_ar']) ?></span>
                            <span class="lang-en"><?= htmlspecialchars($slide['btn_text_en']) ?></span>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="slider-controls">
            <button class="prev-slide" id="nextSlide">&#10095;</button> 
            <button class="next-slide" id="prevSlide">&#10094;</button>
        </div>
        <div class="slider-dots" id="sliderDots">
            <?php foreach ($sliders as $index => $slide): ?>
                <span class="dot <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>"></span>
            <?php endforeach; ?>
        </div>
    </section>
    <div></div>
<div class="container neo-trust-wrap"><div class="neo-trust neo-reveal">
<div class="neo-trust-item"><div class="neo-trust-icon"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg></div><div><strong><span class="lang-ar">جودة نلتزم بها في كل مرحلة</span><span class="lang-en">Quality we uphold at every stage</span></strong><small><span class="lang-ar">من اختيار المواد الخام إلى التصنيع والتعبئة، نحرص على ثبات الجودة ومطابقة مواصفات منتجاتنا.</span><span class="lang-en">From selecting raw materials to manufacturing and packaging, we ensure consistent quality and that our products meet their specifications.</span></small></div></div>
<div class="neo-trust-item"><div class="neo-trust-icon"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2.8l8 4.4v9.6l-8 4.4-8-4.4V7.2l8-4.4z"/><path d="M4 7.2l8 4.4 8-4.4M12 11.6v9.6"/></svg></div><div><strong><span class="lang-ar">تنوع يلبي مختلف الاحتياجات</span><span class="lang-en">Variety that meets different needs</span></strong><small><span class="lang-ar">مجموعة واسعة من المنتجات الغذائية التي تجمع فئات متعددة تحت علامة واحدة، لتلبية متطلبات الأسواق والعملاء.</span><span class="lang-en">A wide range of food products covering many categories under one brand, to meet the needs of markets and customers.</span></small></div></div>
<div class="neo-trust-item"><div class="neo-trust-icon"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.6 3.9 5.6 3.9 9S14.600 18.400 12 21c-2.600-2.600-3.900-5.600-3.900-9S9.400 5.600 12 3z"/></svg></div><div><strong><span class="lang-ar">شراكات تمتد عبر الأسواق</span><span class="lang-en">Partnerships across markets</span></strong><small><span class="lang-ar">نعمل مع شركائنا حول العالم لبناء علاقات تجارية مستدامة قائمة على الثقة والالتزام وتلبية احتياجاتهم.</span><span class="lang-en">We work with partners around the world to build lasting business relationships based on trust, commitment and meeting their needs.</span></small></div></div>
</div></div>
<div class="container neo-tagline neo-reveal"><b>ALSAADAH</b><p class="lang-ar">خبرة في صناعة الغذاء، وحضور في أسواق العالم.</p><p class="lang-en">Food Manufacturing Expertise. Global Market Presence.</p></div>
<?php if (count($categories) > 0): ?>
<section class="neo-section neo-categories"><div class="neo-veggie-field" aria-hidden="true"><span class="produce-shape shape-1"></span><span class="produce-shape shape-2"></span><span class="produce-shape shape-3"></span><span class="produce-shape shape-4"></span><span class="produce-shape shape-5"></span><span class="produce-shape shape-6"></span><span class="produce-shape shape-7"></span><span class="produce-shape shape-8"></span></div><div class="container">
<div class="neo-section-head neo-cat-head neo-reveal"><div><span class="neo-eyebrow"><span class="lang-ar">منتجات السعادة</span><span class="lang-en">AL SAADAH PRODUCTS</span></span><h2><span class="lang-ar">عالم متكامل من المنتجات الغذائية</span><span class="lang-en">A complete world of food products</span></h2><p><span class="lang-ar">نقدم أكثر من 200 منتج غذائي ضمن مجموعة متنوعة من الأصناف والنكهات، بجودة نحرص عليها في كل منتج، لتلبية احتياجات الأسواق والمستهلكين حول العالم.</span><span class="lang-en">We offer more than 200 food products across a wide range of varieties and flavors, with a quality we protect in every product, to meet the needs of markets and consumers around the world.</span></p><a href="products.php" class="neo-text-link"><span class="lang-ar">اكتشف جميع منتجاتنا ←</span><span class="lang-en">Discover all our products →</span></a></div></div>
<div class="neo-category-grid"><?php foreach (array_slice($categories, 0, 8) as $index => $cat): ?>
<a href="products.php?category=<?= htmlspecialchars($cat['slug']) ?>" class="neo-category neo-reveal" style="transition-delay:<?= min($index * 80,320) ?>ms"><img src="<?= htmlspecialchars($cat['image_path']) ?>" alt="<?= htmlspecialchars($cat['name_ar']) ?>" loading="lazy"><div class="neo-category-content"><h3><span class="lang-ar"><?= htmlspecialchars($cat['name_ar']) ?></span><span class="lang-en"><?= htmlspecialchars($cat['name_en']) ?></span></h3><span><span class="lang-ar">اكتشف القسم</span><span class="lang-en">Explore category</span></span></div></a>
<?php endforeach; ?></div><div class="neo-center neo-reveal"><a href="products.php" class="neo-btn"><span class="lang-ar">اكتشف باقي المنتجات</span><span class="lang-en">Discover the rest of our products</span> ↙</a></div></div></section><?php endif; ?>
<?php if (count($featured_products) > 0): ?>
<section class="neo-section neo-products"><div class="neo-veggie-field" aria-hidden="true"><span class="produce-shape shape-1"></span><span class="produce-shape shape-2"></span><span class="produce-shape shape-3"></span><span class="produce-shape shape-4"></span><span class="produce-shape shape-5"></span><span class="produce-shape shape-6"></span><span class="produce-shape shape-7"></span><span class="produce-shape shape-8"></span></div><div class="container">
<div class="neo-section-head neo-reveal"><div><h2><span class="lang-ar">منتجات جديدة</span><span class="lang-en">New Products</span></h2></div></div>
<div class="neo-slider neo-reveal" id="newProducts"><button type="button" class="neo-slider-btn neo-slider-prev" aria-label="Previous">&#10094;</button><div class="neo-slider-track"><?php foreach ($featured_products as $index => $product): ?>
<article class="neo-product neo-slide-card"><div class="neo-product-media"><span class="neo-product-badge"><span class="lang-ar">منتجات جديدة</span><span class="lang-en">New Products</span></span><img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name_ar']) ?>" loading="lazy"></div><div class="neo-product-info"><span class="neo-product-cat"><span class="lang-ar"><?= htmlspecialchars($product['cat_ar']) ?></span><span class="lang-en"><?= htmlspecialchars($product['cat_en']) ?></span></span><h3><span class="lang-ar"><?= htmlspecialchars($product['name_ar']) ?></span><span class="lang-en"><?= htmlspecialchars($product['name_en']) ?></span></h3><a class="neo-product-link" href="product-details.php?id=<?= (int)$product['id'] ?>"><span class="lang-ar">اكتشف المنتج</span><span class="lang-en">Discover product</span><i>↙</i></a></div></article>
<?php endforeach; ?></div><button type="button" class="neo-slider-btn neo-slider-next" aria-label="Next">&#10095;</button></div><div class="neo-center neo-reveal"><a href="products.php" class="neo-btn"><span class="lang-ar">شاهد المجموعة كاملة</span><span class="lang-en">View the Full Collection</span> ↙</a></div>
</div></section><?php endif; ?>
<section class="neo-section neo-story"><div class="neo-veggie-field" aria-hidden="true"><span class="produce-shape shape-1"></span><span class="produce-shape shape-2"></span><span class="produce-shape shape-3"></span><span class="produce-shape shape-4"></span><span class="produce-shape shape-5"></span><span class="produce-shape shape-6"></span><span class="produce-shape shape-7"></span><span class="produce-shape shape-8"></span></div><div class="container neo-story-grid">
<div class="neo-story-visual is-map neo-reveal"><div class="neo-story-image"><img src="images/ui/world-map.svg" alt="أسواق السعادة حول العالم" loading="lazy"></div><div class="neo-story-stamp"><span class="lang-ar">السعادة…<br>إلى جميع أنحاء العالم</span><span class="lang-en">AL SAADAH…<br>TO EVERY CORNER OF THE WORLD</span></div></div>
<div class="neo-reveal"><span class="neo-eyebrow"><span class="lang-ar">قصة السعادة</span><span class="lang-en">THE AL SAADAH STORY</span></span><h2><span class="lang-ar">من جذور دمشقية…<br>إلى موائد العالم</span><span class="lang-en">From Damascus roots… to tables around the world</span></h2><div class="neo-story-copy"><span class="lang-ar"><p>بدأت حكاية السعادة في دمشق عام 1990، على يد الحاج سعيد مصطفى طبانة وعائلته، انطلاقاً من شغف بصناعة الأغذية وتقديم نكهات أصيلة تجمع بين جودة المنتج وعراقة المذاق.</p><p>ومن قلب الغوطة الدمشقية، انطلقت مسيرتنا في تطوير المنتجات وتوسيع نطاق الإنتاج، مع الحرص على تلبية احتياجات المستهلكين وتقديم تشكيلة متنوعة من المنتجات الغذائية التي تثري موائد العائلات.</p><p>ومع نمو أعمالنا وتوسع أسواقنا، افتتحنا مصنعنا في مصر عام 2014، لتكون خطوة جديدة في مسيرة السعادة نحو تعزيز قدراتنا الإنتاجية والوصول إلى أسواق أوسع.</p><p>واليوم، وبعد أكثر من 35 عاماً من الخبرة، تواصل السعادة مسيرتها من خلال مصانعها في سوريا ومصر، مقدّمةً أكثر من 200 منتج غذائي، تصل إلى أسواق أكثر من 35 دولة حول العالم، حاملةً معها روح البدايات والتزامنا المستمر بالجودة.</p><p><strong>السعادة… حكاية عائلة، ومسيرة صناعة، وطعم يصل إلى العالم.</strong></p></span><span class="lang-en"><p>The Al Saadah story began in Damascus in 1990, led by Haj Saeed Mustafa Tabbaneh and his family, driven by a passion for food making and for offering authentic flavors that combine product quality with a rich heritage of taste.</p><p>From the heart of Damascus's Ghouta, our journey took off: developing products and expanding production, while meeting consumers' needs and offering a varied range of food products that enrich family tables.</p><p>As our business grew and our markets widened, we opened our factory in Egypt in 2014, a new step in Al Saadah's journey to strengthen our production capacity and reach wider markets.</p><p>Today, after more than 35 years of experience, Al Saadah continues through its factories in Syria and Egypt, offering more than 200 food products that reach markets in more than 35 countries around the world, carrying with it the spirit of our beginnings and our constant commitment to quality.</p><p><strong>Al Saadah… a family story, an industry journey, and a taste that reaches the world.</strong></p></span></div><a href="about.php" class="neo-btn"><span class="lang-ar">تعرّف على قصتنا</span><span class="lang-en">Get to Know Us</span> ↙</a></div>
</div></section>
<section class="neo-section neo-video"><div class="container"><div class="neo-section-head neo-reveal"><div><span class="neo-eyebrow"><span class="lang-ar">شاهد السعادة</span><span class="lang-en">WATCH AL SAADAH</span></span><h2><span class="lang-ar">فيلم وثائقي عن السعادة</span><span class="lang-en">Al Saadah documentary</span></h2></div></div><div class="neo-video-frame neo-reveal"><iframe src="https://www.youtube.com/embed/PbiPEZiACbw" title="فيلم وثائقي شركة السعادة للأغذية" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div></div></section>
<section class="neo-numbers"><div class="neo-veggie-field" aria-hidden="true"><span class="produce-shape shape-1"></span><span class="produce-shape shape-2"></span><span class="produce-shape shape-3"></span><span class="produce-shape shape-4"></span><span class="produce-shape shape-5"></span><span class="produce-shape shape-6"></span><span class="produce-shape shape-7"></span><span class="produce-shape shape-8"></span></div><div class="container neo-number-grid">
<div class="neo-number neo-reveal"><strong data-count="200" data-suffix="+">+200</strong><span><span class="lang-ar">صنف على مائدتك</span><span class="lang-en">Products for your table</span></span></div>
<div class="neo-number neo-reveal"><strong data-count="35" data-suffix="+">+35</strong><span><span class="lang-ar">دولة تصلها منتجاتنا</span><span class="lang-en">Countries our products reach</span></span></div>
<div class="neo-number neo-reveal"><strong data-count="35" data-suffix="+">+35</strong><span><span class="lang-ar">عامًا من الثقة</span><span class="lang-en">Years of trust</span></span></div>
</div></section>
<section class="neo-cta-section"><div class="neo-veggie-field" aria-hidden="true"><span class="produce-shape shape-1"></span><span class="produce-shape shape-2"></span><span class="produce-shape shape-3"></span><span class="produce-shape shape-4"></span><span class="produce-shape shape-5"></span><span class="produce-shape shape-6"></span><span class="produce-shape shape-7"></span><span class="produce-shape shape-8"></span></div><div class="container"><div class="neo-cta neo-reveal"><div class="neo-cta-inner"><div><span class="neo-eyebrow" style="color:var(--neo-accent)"><span class="lang-ar">تواصل معنا</span><span class="lang-en">GET IN TOUCH</span></span><h2><span class="lang-ar">هل تبحث عن شريك موثوق؟</span><span class="lang-en">Looking for a trusted partner?</span></h2><p><span class="lang-ar">يسعدنا أن نتعاون معك في الاستيراد أو التوزيع. راسل فريقنا في العاشر من رمضان أو في ريف دمشق، وسنعود إليك سريعًا.</span><span class="lang-en">We would be glad to work with you on import or distribution. Write to our team in 10th of Ramadan or Rural Damascus and we will get back to you quickly.</span></p></div><a href="contact.php" class="neo-btn"><span class="lang-ar">ابدأ التعاون</span><span class="lang-en">Start Working Together</span> ↙</a></div></div></div></section>
</main>
<?php include 'footer.php'; ?>
<script src="assets/js/index.js" defer></script>
</body></html>
