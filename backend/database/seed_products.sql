-- Import after schema.sql. This restores the 60 products originally shown in the supplied Ward frontend.

-- Re-running this file will not duplicate products with the same name.

START TRANSACTION;

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Garden Rose', c.id, 45.00, 30, 'A timeless bloom with soft petals, romantic colors and a beautiful, full shape.', 'imges/WhatsApp Image 2026-10-17 at 12.45.21 AM.jpeg'
FROM categories c WHERE c.name = 'Flowers'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Garden Rose');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Sunflower', c.id, 35.00, 25, 'Bright golden petals and a sunny personality, perfect for cheerful gifts.', 'imges/WhatsApp Image 2026-10-17 at 12.48.11 AM.jpeg'
FROM categories c WHERE c.name = 'Flowers'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Sunflower');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Tulip', c.id, 70.00, 40, 'Elegant cup-shaped petals, available in lovely colors for every mood.', 'https://images.unsplash.com/photo-1520763185298-1b434c919102?auto=format&fit=crop&w=700&q=85'
FROM categories c WHERE c.name = 'Flowers'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Tulip');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Lily', c.id, 85.00, 20, 'Graceful, statement-making flowers with striking petals and a lovely fragrance in many varieties.', 'imges/WhatsApp Image 2026-10-17 at 12.50.40 AM.jpeg'
FROM categories c WHERE c.name = 'Flowers'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Lily');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Orchid', c.id, 120.00, 15, 'Sculptural, delicate blooms that bring a sophisticated touch to any arrangement.', 'imges/WhatsApp Image 2026-10-17 at 12.55.24 AM.jpeg'
FROM categories c WHERE c.name = 'Flowers'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Orchid');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Double Anemone', c.id, 65.00, 18, 'Layered, delicate petals with a charming center and an artistic look.', 'imges/WhatsApp Image 2026-11-22 at 4.29.49 PM.jpeg'
FROM categories c WHERE c.name = 'Flowers'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Double Anemone');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Pink Baladi Rose', c.id, 25.00, 50, 'Lush, ruffled petals with a rich, nostalgic fragrance and timeless charm', 'imges/WhatsApp Image 2026-11-22 at 4.23.00 PM.jpeg'
FROM categories c WHERE c.name = 'Flowers'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Pink Baladi Rose');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Purple Aster', c.id, 25.00, 35, 'Star-shaped, vibrant violet petals with a sunny golden center and a wildflower charm.', 'imges/WhatsApp Image 2026-11-22 at 4.39.26 PM.jpeg'
FROM categories c WHERE c.name = 'Flowers'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Purple Aster');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Midnight Red Roses', c.id, 3200.00, 5, 'A lavish dome of 100 velvety red roses, dramatically wrapped in matte black for a bold romantic statement.', 'imges/WhatsApp Image 2026-11-22 at 5.19.17 PM.jpeg'
FROM categories c WHERE c.name = 'Bouquets'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Midnight Red Roses');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Soft Pastel Dream', c.id, 850.00, 8, 'A dreamy blend of blush pink and ivory roses, delicate carnations, baby''s breath, and fresh eucalyptus wrapped in soft blush paper .', 'imges/WhatsApp Image 2026-11-22 at 5.19.25 PM.jpeg'
FROM categories c WHERE c.name = 'Bouquets'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Soft Pastel Dream');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Pink Lily & Rose Symphony', c.id, 1670.00, 6, 'Fragrant pink lilies nestled among creamy white and rose-pink roses with tinted pink baby''s breath, wrapped in crisp white layers.', 'imges/WhatsApp Image 2026-11-22 at 5.19.47 PM.jpeg'
FROM categories c WHERE c.name = 'Bouquets'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Pink Lily & Rose Symphony');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Velvet Berry Bouquet', c.id, 1600.00, 7, 'Rich garden roses, deep crimson blooms, and vibrant pink hydrangea accented with burgundy foliage in a bold matte black wrap.', 'imges/WhatsApp Image 2026-11-22 at 5.19.55 PM.jpeg'
FROM categories c WHERE c.name = 'Bouquets'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Velvet Berry Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Pure Ivory Tulip Bouquet', c.id, 1120.00, 10, 'Soft white tulips framed by airy cream baby''s breath and tied with natural twine for a clean, effortless charm.', 'imges/WhatsApp Image 2026-11-22 at 5.20.02 PM.jpeg'
FROM categories c WHERE c.name = 'Bouquets'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Pure Ivory Tulip Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Pink Spray Rose Grand', c.id, 2265.00, 4, 'A lush, voluminous cloud of blush, pink, and magenta spray roses wrapped in airy white ruffled layers for a romantic finish.', 'imges/WhatsApp Image 2026-11-22 at 5.20.11 PM.jpeg'
FROM categories c WHERE c.name = 'Bouquets'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Pink Spray Rose Grand');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Crimson & Ivory Harmony Bouquet', c.id, 1225.00, 9, 'Deep crimson and creamy white roses accented with delicate purple statice, wrapped in tall warm kraft layers and tied with natural twine.', 'imges/WhatsApp Image 2026-11-22 at 5.20.57 PM.jpeg'
FROM categories c WHERE c.name = 'Bouquets'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Crimson & Ivory Harmony Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Plum & Orchid Grace Bouquet', c.id, 2125.00, 5, 'Delicate white-blush orchids paired with soft pink and peach spray roses and hints of statice, wrapped in tall plum layers with a sheer tulle accent.', 'imges/WhatsApp Image 2026-11-22 at 5.22.25 PM.jpeg'
FROM categories c WHERE c.name = 'Bouquets'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Plum & Orchid Grace Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Sweet Birthday Rose Bouquet', c.id, 900.00, 8, 'Soft pink and creamy white roses accented with fresh eucalyptus in crisp white wrapping, topped with a gold birthday pick.', 'imges/WhatsApp Image 2026-11-23 at 6.07.50 AM.jpeg'
FROM categories c WHERE c.name = 'Birthday'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Sweet Birthday Rose Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Sweet Celebration Rose Bouquet', c.id, 2300.00, 4, 'A lavish arrangement of pink and fuchsia roses surrounding a mini birthday cake, accented with eucalyptus and a decorative butterfly in ruffled pink wrapping.', 'imges/WhatsApp Image 2026-11-23 at 6.07.51 AM.jpeg'
FROM categories c WHERE c.name = 'Birthday'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Sweet Celebration Rose Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Joyful Pink Medley', c.id, 1900.00, 6, 'A lush mix of pink gerbera daisies, blush and rose-pink spray roses, small blooms, and orange berries wrapped in textured white mesh with a birthday ribbon.', 'imges/WhatsApp Image 2026-11-23 at 6.07.52 AM.jpeg'
FROM categories c WHERE c.name = 'Birthday'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Joyful Pink Medley');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Scarlet Wish Flower Box', c.id, 1700.00, 7, 'Velvety red roses and spray roses paired with delicate white blooms and baby''s breath in blush wrapping, presented in a round white hatbox with three birthday balloons.', 'imges/WhatsApp Image 2026-11-23 at 6.10.42 AM.jpeg'
FROM categories c WHERE c.name = 'Birthday'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Scarlet Wish Flower Box');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Sweet Velvet Chocolate Box', c.id, 2100.00, 5, 'A round black hatbox half-filled with velvety red roses and half-packed with golden Ferrero Rocher chocolates, finished with a ribbon bow and a gold heart birthday topper.', 'imges/WhatsApp Image 2026-11-23 at 6.32.05 AM.jpeg'
FROM categories c WHERE c.name = 'Birthday'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Sweet Velvet Chocolate Box');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Sweet Love Birthday Trio', c.id, 1550.00, 9, 'A classic bouquet of six red roses with baby''s breath in matte black wrap, paired with a plush red teddy bear and a pink Happy Birthday cake.', 'imges/WhatsApp Image 2026-11-23 at 6.32.38 AM.jpeg'
FROM categories c WHERE c.name = 'Birthday'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Sweet Love Birthday Trio');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Midnight Rose & Berry Cake Bouquet', c.id, 2200.00, 3, 'A luxurious arrangement of deep red roses and fresh eucalyptus surrounding a berry-topped mini cake, wrapped in matte black layers with ruffled tulle and a birthday ribbon.', 'imges/WhatsApp Image 2026-11-23 at 6.34.30 AM.jpeg'
FROM categories c WHERE c.name = 'Birthday'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Midnight Rose & Berry Cake Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Midnight Crimson Birthday Set', c.id, 1950.00, 6, 'A lush, full dome of red roses and spray roses accented with green hypericum berries in matte black wrapping, finished with a red ribbon and a sleek black Happy Birthday topper.', 'imges/WhatsApp Image 2026-11-23 at 6.35.06 AM.jpeg'
FROM categories c WHERE c.name = 'Birthday'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Midnight Crimson Birthday Set');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Mauve & Magenta Rose Bouquet', c.id, 1350.00, 8, 'Two-tone blush and berry-edged roses with exposed stems, wrapped in soft blush layers and finished with a satin ribbon.', 'imges/WhatsApp Image 2026-11-24 at 6.40.25 AM.jpeg'
FROM categories c WHERE c.name = 'Love'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Mauve & Magenta Rose Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Royal Red Rose Dome', c.id, 3800.00, 3, 'A lavish, full dome of velvety red roses with exposed green stems, wrapped in matte black layers and finished with a crisp white ribbon.', 'imges/WhatsApp Image 2026-11-24 at 6.40.33 AM.jpeg'
FROM categories c WHERE c.name = 'Love'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Royal Red Rose Dome');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Ivory & Crimson Classic Bouquet', c.id, 1100.00, 7, 'Deep red roses accented with purple statice and fresh eucalyptus, wrapped in tall ivory layers and tied with a burgundy satin ribbon.', 'imges/WhatsApp Image 2026-11-24 at 5.32.58 PM.jpeg'
FROM categories c WHERE c.name = 'Love'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Ivory & Crimson Classic Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Velvet Rose & Lace Burlap Bouquet', c.id, 2200.00, 5, 'A full dome of velvety red roses with exposed stems, wrapped in natural burlap trimmed with delicate lace and finished with a twine and satin ribbon.', 'imges/WhatsApp Image 2026-11-24 at 5.33.07 PM.jpeg'
FROM categories c WHERE c.name = 'Love'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Velvet Rose & Lace Burlap Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Rustic Red Rose & Truffle Box', c.id, 1650.00, 6, 'Deep red roses with red hypericum berries and lush greenery nestled around a ribbon-tied chocolate box, wrapped in ruffled kraft paper with twine.', 'imges/WhatsApp Image 2026-11-24 at 5.33.03 PM.jpeg'
FROM categories c WHERE c.name = 'Love'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Rustic Red Rose & Truffle Box');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Ruby & Blush Rose Bouquet', c.id, 1450.00, 8, 'A vibrant blend of red, hot pink, and soft blush roses with exposed green stems, wrapped in matte ivory layers and tied with a satin ribbon.', 'imges/WhatsApp Image 2026-11-24 at 6.40.58 AM.jpeg'
FROM categories c WHERE c.name = 'Love'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Ruby & Blush Rose Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Pastel Pink Rose Bouquet', c.id, 1400.00, 10, 'Delicate soft pink roses with exposed green stems, wrapped in matte ivory layers and tied with a satin ribbon.', 'imges/WhatsApp Image 2026-11-24 at 6.41.36 AM.jpeg'
FROM categories c WHERE c.name = 'Love'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Pastel Pink Rose Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Velvet Red Rose Box', c.id, 1650.00, 5, 'A lush dome of velvety red roses arranged neatly in a sleek white cylindrical hatbox for a timeless, minimalist look.', 'imges/WhatsApp Image 2026-11-24 at 6.41.42 AM.jpeg'
FROM categories c WHERE c.name = 'Love'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Velvet Red Rose Box');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Berry & Blush Graduation Box', c.id, 1750.00, 6, 'A vibrant mix of pink roses, spray roses, and deep magenta gerberas accented with purple statice in a black cylindrical hatbox, topped with a classic graduation cap and finished with a fuchsia satin ribbon.', 'imges/WhatsApp Image 2026-11-24 at 6.51.30 AM.jpeg'
FROM categories c WHERE c.name = 'Graduation'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Berry & Blush Graduation Box');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Pastel Graduation Rose Bouquet', c.id, 1850.00, 8, 'A lush bouquet of soft blush spray roses, pink gerberas, and fresh eucalyptus wrapped in creamy layers, accented with a mini black graduation cap and a personalized congratulatory ribbon.', 'imges/WhatsApp Image 2026-11-24 at 6.51.36 AM.jpeg'
FROM categories c WHERE c.name = 'Graduation'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Pastel Graduation Rose Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Pink Blossom Graduation Set', c.id, 1850.00, 7, 'Pink roses and spray roses accented with white blooms, berries, and fresh eucalyptus in soft ivory and mesh wrapping with a blush ribbon, finished with a mini graduation cap, graduation card, and two balloons.', 'imges/WhatsApp Image 2026-11-24 at 6.51.43 AM.jpeg'
FROM categories c WHERE c.name = 'Graduation'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Pink Blossom Graduation Set');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Mauve & Blush Graduation Bouquet & Balloons', c.id, 2350.00, 4, 'A lush mixed bouquet of pink lilies, white and mauve roses, pink spray roses, blue-purple eryngium, and a central white chrysanthemum wrapped in crisp white layers with a grey ribbon, accented with a gold Arabic graduation topper and two graduation balloons.', 'imges/WhatsApp Image 2026-11-24 at 6.16.46 PM.jpeg'
FROM categories c WHERE c.name = 'Graduation'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Mauve & Blush Graduation Bouquet & Balloons');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Royal Graduation Cake & Rose Bouquet', c.id, 2650.00, 3, 'A grand ruffled bouquet of mauve, pink, and peach roses, spray roses, white chamomile blooms, and greenery centering a mini floral-topped cake, accented with butterflies, a mini graduation cap, and a custom congratulatory ribbon.', 'imges/WhatsApp Image 2026-11-24 at 6.51.48 AM.jpeg'
FROM categories c WHERE c.name = 'Graduation'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Royal Graduation Cake & Rose Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Ivory Rose & White Orchid Graduation Bouquet', c.id, 2150.00, 5, 'Creamy ivory roses paired with delicate white orchids, white filler blooms, and fresh greenery in soft cream wrapping with a white ribbon, accented with silver orbs, butterflies, a mini graduation cap, and a "Mabrouk Al-Takharruj" ribbon.', 'imges/WhatsApp Image 2026-11-24 at 6.51.53 AM.jpeg'
FROM categories c WHERE c.name = 'Graduation'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Ivory Rose & White Orchid Graduation Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Velvet Red Rose Graduation Bouquet', c.id, 1650.00, 9, 'Deep red roses accented with delicate white baby''s breath, wrapped in crisp white layers with a red satin ribbon, and finished with a mini black graduation cap and a "Class of 2026" topper.', 'imges/WhatsApp Image 2026-11-24 at 6.52.06 AM.jpeg'
FROM categories c WHERE c.name = 'Graduation'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Velvet Red Rose Graduation Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'White Elegance Graduation Box', c.id, 1600.00, 6, 'White and cream roses accented with delicate white baby''s breath, mini green mums, and glossy greenery in a white circular hatbox finished with a black satin bow and a black graduation cap topper.', 'imges/WhatsApp Image 2026-11-24 at 6.51.57 AM.jpeg'
FROM categories c WHERE c.name = 'Graduation'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'White Elegance Graduation Box');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Vibrant Tulip & Olive Ribbon Bouquet', c.id, 1950.00, 7, 'A cheerful medley of white, yellow, coral, and blush tulips with natural green foliage, wrapped in textured burlap and finished with an olive green satin ribbon.', 'imges/WhatsApp Image 2026-10-16 at 11.12.33 PM.jpeg'
FROM categories c WHERE c.name = 'Just Because'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Vibrant Tulip & Olive Ribbon Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Velvet Violet & Ivory Woven Vase', c.id, 2450.00, 4, 'An expressive arrangement of white, lilac, and deep pink roses, purple and white lisianthus, purple alstroemeria, spray roses, and eryngium in a tall glass vase accented with woven beige detail and white pebbles.', 'imges/WhatsApp Image 2026-11-24 at 6.58.17 PM.jpeg'
FROM categories c WHERE c.name = 'Just Because'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Velvet Violet & Ivory Woven Vase');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Rustic Red Rose Petite Bouquet', c.id, 650.00, 12, 'Four deep red roses paired with feathery fern fronds and lush greenery in natural kraft wrapping with a soft grey tulle accent, tied with twine and a gift tag.', 'imges/WhatsApp Image 2026-11-24 at 6.52.18 PM.jpeg'
FROM categories c WHERE c.name = 'Just Because'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Rustic Red Rose Petite Bouquet');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Golden Rose Black Cylindrical Box', c.id, 1750.00, 5, 'Bright yellow roses arranged in a lush dome atop a tall black velvet cylindrical hatbox, finished with a sleek black satin ribbon for a bold, modern contrast.', 'imges/WhatsApp Image 2026-11-24 at 6.56.26 PM.jpeg'
FROM categories c WHERE c.name = 'Just Because'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Golden Rose Black Cylindrical Box');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Blush Rose & Pink Gypsophila Glass Vase', c.id, 2100.00, 6, 'A lush dome of cream roses and soft blush spray roses surrounded by vibrant pink baby''s breath and fresh eucalyptus in a clear cylindrical glass vase finished with a satin ribbon.', 'imges/WhatsApp Image 2026-11-24 at 6.40.52 AM.jpeg'
FROM categories c WHERE c.name = 'Just Because'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Blush Rose & Pink Gypsophila Glass Vase');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Pastel Pink Single Rose with Card', c.id, 150.00, 20, 'A single soft blush pink rose on a long green stem wrapped in clear cellophane, tied with an ivory satin ribbon, and finished with a sweet greeting card.', 'imges/WhatsApp Image 2026-11-24 at 6.56.39 PM.jpeg'
FROM categories c WHERE c.name = 'Just Because'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Pastel Pink Single Rose with Card');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Elegant White Lilies & Blush Wrap', c.id, 1850.00, 7, 'Fresh white lilies with unopened green buds and natural foliage wrapped in soft dusty blush paper and finished with an ivory satin ribbon for a serene, timeless look.', 'imges/WhatsApp Image 2026-11-22 at 5.25.37 PM.jpeg'
FROM categories c WHERE c.name = 'Just Because'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Elegant White Lilies & Blush Wrap');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Velvet Red Rose Editorial Tote', c.id, 1450.00, 5, 'Deep red roses with long stems tied with a red satin ribbon and styled with an editorial backdrop inside a clear structured gift bag finished with a satin-wrapped handle and red bow.', 'imges/WhatsApp Image 2026-11-24 at 7.21.57 PM.jpeg'
FROM categories c WHERE c.name = 'Just Because'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Velvet Red Rose Editorial Tote');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 1', c.id, 35.00, 30, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.45.57 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 1');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 2', c.id, 65.00, 25, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.46.02 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 2');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 3', c.id, 65.00, 25, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.46.07 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 3');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 4', c.id, 30.00, 35, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.46.11 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 4');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 5', c.id, 35.00, 30, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.46.15 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 5');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 6', c.id, 45.00, 28, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.46.19 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 6');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 7', c.id, 75.00, 20, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.46.46 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 7');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 8', c.id, 55.00, 22, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.46.51 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 8');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 9', c.id, 30.00, 30, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.47.46 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 9');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 10', c.id, 60.00, 20, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.47.52 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 10');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 11', c.id, 75.00, 18, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.47.56 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 11');

INSERT INTO products (name, category_id, price, stock, description, image)
SELECT 'Greeting Card 12', c.id, 55.00, 22, NULL, 'imges/WhatsApp Image 2026-11-24 at 7.46.23 PM.jpeg'
FROM categories c WHERE c.name = 'Cards'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Greeting Card 12');

COMMIT;
