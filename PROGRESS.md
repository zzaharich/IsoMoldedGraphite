# PROGRESS — isomoldedgraphite.com

> Пишеш «продовжуємо» → Claude читає цей файл і починає з «Наступний крок».

## Зараз
**Етап 1 · Контент-план** — в роботі

Контент-план (Claude Sheet): https://claude.ai/artifact/SJPnd5g89whW8dNBwYaHrw
Вкладки: Сторінки · Грейди · Блог

## Наступний крок
1. ✅ Вкладку «Грейди» заповнено: 20 грейдів (CNG + GraphiteCentral).
   Zahar: вирішити, під якими назвами грейди йдуть на isomoldedgraphite.com (див. «Відкриті питання»).
2. Zahar: перевірити ключі з колонки «Ключ — гіпотеза» в Google Keyword Planner, вписати обсяги.
3. Zahar: у вкладці «Блог» позначити «Підходить нам?».
4. Налаштування → Постійні посилання → власна структура `/blog/%postname%/`.
5. Після цього — етап 2 · Дизайн.

## Де що лежить
- Контент-план (Claude Sheet): https://claude.ai/artifact/SJPnd5g89whW8dNBwYaHrw — вкладки Сторінки · Грейди · Блог · Фото
- Дошка плану (Whiteboard): https://claude.ai/artifact/FWAfwcEjmJJGjSHGzvke56
- Репозиторій теми: https://github.com/zzaharich/IsoMoldedGraphite (корінь = wp-content/themes/isomolded)
- Сайт локально: WordPress Studio, ~/Studio/isomoldedgraphite

## Зроблено
- [x] Сайт `isomoldedgraphite` у WordPress Studio (WP 7.2)
- [x] Репозиторій IsoMoldedGraphite склоновано в `wp-content/themes/isomolded`
- [x] Каркас блочної теми: style.css, theme.json, functions.php, index, header, footer
- [x] Тема IsoMolded активна, перший коміт на GitHub (етап 0 закрито)
- [x] Контент-план: 14 сторінок, шаблон даних грейдів, 8 тем блогу

## Рішення
- Хостинг: Hostinger. Тему оновлюємо через Git-деплой (етап 8), директорія `wp-content/themes/isomolded`. НЕ корінь public_html.
- Продукти: кастомний тип запису `material` + таксономія `material-type`, без WooCommerce.
- Тема: власна блочна (FSE), стилі в theme.json.

- Мова сайту: тільки англійська.
- Email bariteworld@optonline.net лишаємо поруч з order@.
- Нові сторінки: /examples/ (фото готової продукції), /thank-you/ (ціль конверсії Google Ads).
- Блог: URL /blog/[slug]/, сторінки без префікса.

- ФОКУС САЙТУ: 4 спецграфіти (isostatic, molded, extruded, vibrated) = головні «pillar»-сторінки.
  Решта продукції — вторинна, у розділі /graphite-products/, кожна сторінка посилається на свою категорію.
- Головний постачальник: Beijing Great Wall (bjgreatwall.com / .cn) — грейди IFS-1…5, M1–M2, EGK-1…4, VSK-1…4 + фото продукції.
  Вторинні продукти Great Wall (вироби, фетр, flexible, CFC, carbon fiber) додаємо ПІСЛЯ запуску.
- Джерела: CNG (додатковий постачальник) — дані й зміст беремо та розширюємо;
  GraphiteCentral.com (наш інший сайт) — дані беремо, ТЕКСТ ПИШЕМО НАНОВО (дубль контенту шкодить SEO обом сайтам);
  xrgraphite.com — лише як зразок структури, тексти не копіюємо.
- Шаблон сторінки категорії: інтро → чому цей графіт → фото → що це → таблиця грейдів → очищення/кастом →
  розміри → застосування → порівняння з іншими типами → обробка за кресленням → FAQ → RFQ.

- Власна серія грейдів: IMS-[тип][мін. щільність×100][зерно], напр. IMS-I91U (IMS = IsoMolded Specialty; IMG відкинули — читається як «image»).
  Тип I/M/E/V; зерно U ≤10 µm, F ≤50 µm, M ≈0.8 мм, C ≥2 мм. 15 грейдів Great Wall; CNG — резерв, не публікуємо.
- Vibrated: беремо VSK від Great Wall (VGK з GraphiteCentral прибрали).
- Фото: на розробці — фото Great Wall (з водяним знаком) як плейсхолдери; перед запуском заміна на чисті.
  Список — вкладка «Фото» в контент-плані. Плейсхолдери НЕ комітимо в репозиторій (він публічний).

## Відкриті питання
- (поки немає)
- Які застосування реально продаємо (EDM, лиття, тиглі)? → визначає теми блогу.

## Вивчено
- (етап 3) theme.json, ієрархія шаблонів
