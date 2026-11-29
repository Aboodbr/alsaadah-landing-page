-- Replaces the home slider text with the 4 slides the client approved (Nov 29).
-- Images are untouched. Works on the first 4 slides ordered by id. Run once in phpMyAdmin on the site database.
-- English text and the button links (about.php / products.php / contact.php) are my additions, edit if you want.

UPDATE sliders SET
  title_ar='خبرة تمتد منذ عام 1990',
  title_en='Experience Since 1990',
  desc_ar='من دمشق انطلقت مسيرتنا في صناعة الأغذية، وفي عام 2014 توسّعنا بافتتاح مصنعنا في مصر. واليوم نواصل تطوير أعمالنا بخبرة متراكمة ورؤية صناعية تستهدف الأسواق العالمية.',
  desc_en='Our journey in food manufacturing began in Damascus, and in 2014 we expanded by opening our factory in Egypt. Today we keep developing our business with accumulated experience and an industrial vision aimed at global markets.',
  btn_text_ar='اكتشف قصة السعادة', btn_text_en='Discover the Al Saadah Story', btn_link='about.php'
WHERE id = (SELECT id FROM (SELECT id FROM sliders ORDER BY id LIMIT 1 OFFSET 0) t);

UPDATE sliders SET
  title_ar='محفظة تضم أكثر من 200 منتج',
  title_en='A Portfolio of Over 200 Products',
  desc_ar='نقدم مجموعة متكاملة من المنتجات الغذائية تشمل المعجون والصلصات، المربيات، الطحينة والحلاوة، الزيتون والمخللات، المعلبات، البقوليات والبهارات، لتلبية احتياجات متنوعة من الأسواق والعملاء.',
  desc_en='We offer a complete range of food products including paste and sauces, jams, tahini and halawa, olives and pickles, canned goods, legumes and spices, to meet the varied needs of markets and customers.',
  btn_text_ar='استكشف منتجاتنا', btn_text_en='Explore Our Products', btn_link='products.php'
WHERE id = (SELECT id FROM (SELECT id FROM sliders ORDER BY id LIMIT 1 OFFSET 1) t);

UPDATE sliders SET
  title_ar='منشآت إنتاجية في سوريا ومصر',
  title_en='Production Facilities in Syria and Egypt',
  desc_ar='من خلال مصنعينا في سوريا ومصر، نعتمد منظومة إنتاج ورقابة جودة تضمن ثبات المواصفات والالتزام بمعايير التصنيع والتعبئة، مع مرونة في تلبية متطلبات الأسواق المختلفة.',
  desc_en='Through our two factories in Syria and Egypt, we rely on a production and quality control system that ensures consistent specifications and compliance with manufacturing and packaging standards, with the flexibility to meet the requirements of different markets.',
  btn_text_ar='تعرّف على قدراتنا الصناعية', btn_text_en='Learn About Our Manufacturing Capabilities', btn_link='about.php'
WHERE id = (SELECT id FROM (SELECT id FROM sliders ORDER BY id LIMIT 1 OFFSET 2) t);

UPDATE sliders SET
  title_ar='حضور تجاري في أكثر من 35 دولة',
  title_en='Commercial Presence in 35+ Countries',
  desc_ar='تمتد شبكة تصدير السعادة إلى أكثر من 35 دولة حول العالم، مع حضور في الأسواق العربية والأوروبية والآسيوية والأمريكية، وحرص مستمر على بناء شراكات تجارية طويلة الأمد وتوسيع نطاق انتشار علامتنا.',
  desc_en='Al Saadah''s export network reaches more than 35 countries worldwide, with a presence in Arab, European, Asian and American markets, and a constant commitment to building long-term business partnerships and widening our brand''s reach.',
  btn_text_ar='كن شريكاً لنا', btn_text_en='Become Our Partner', btn_link='contact.php'
WHERE id = (SELECT id FROM (SELECT id FROM sliders ORDER BY id LIMIT 1 OFFSET 3) t);
