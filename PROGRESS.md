# PROGRESS — isomoldedgraphite.com

> Пишеш «продовжуємо» → Claude читає цей файл і починає з «Наступний крок».

## Зараз
**Етап 1 · Контент-план** — в роботі

Контент-план (Claude Sheet): https://claude.ai/artifact/SJPnd5g89whW8dNBwYaHrw
Вкладки: Сторінки · Грейди · Блог

## Наступний крок
1. Zahar: скинути в чат PDF/Excel з характеристиками грейдів → Claude заповнює вкладку «Грейди».
2. Zahar: перевірити ключі з колонки «Ключ — гіпотеза» в Google Keyword Planner, вписати обсяги.
3. Zahar: у вкладці «Блог» позначити «Підходить нам?».
4. Налаштування → Постійні посилання → власна структура `/blog/%postname%/`.
5. Після цього — етап 2 · Дизайн.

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

## Відкриті питання
- Які застосування реально продаємо (EDM, лиття, тиглі)? → визначає теми блогу.

## Вивчено
- (етап 3) theme.json, ієрархія шаблонів
