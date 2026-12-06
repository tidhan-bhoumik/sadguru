<?php
// Schema and starter content. Used only by the installer.
function schema_sql() {
    $t = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';
    return [
"CREATE TABLE IF NOT EXISTS settings (k VARCHAR(60) PRIMARY KEY, v TEXT) $t",
"CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(60) NOT NULL UNIQUE, pass VARCHAR(255) NOT NULL) $t",
"CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, slug VARCHAR(160) NOT NULL UNIQUE, short_desc VARCHAR(255) DEFAULT '', image VARCHAR(255) DEFAULT '', sort INT DEFAULT 0) $t",
"CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY, category_id INT NOT NULL, extra_cats VARCHAR(100) DEFAULT '', name VARCHAR(150) NOT NULL, slug VARCHAR(160) NOT NULL UNIQUE, short_desc VARCHAR(255) DEFAULT '', description TEXT, specs TEXT, image VARCHAR(255) DEFAULT '', sort INT DEFAULT 0, KEY (category_id)) $t",
"CREATE TABLE IF NOT EXISTS pages (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160) NOT NULL, slug VARCHAR(160) NOT NULL UNIQUE, meta_desc VARCHAR(255) DEFAULT '', content MEDIUMTEXT) $t",
"CREATE TABLE IF NOT EXISTS menu_items (id INT AUTO_INCREMENT PRIMARY KEY, location VARCHAR(20) NOT NULL, label VARCHAR(100) NOT NULL, link VARCHAR(255) NOT NULL, sort INT DEFAULT 0) $t",
"CREATE TABLE IF NOT EXISTS rates (id INT AUTO_INCREMENT PRIMARY KEY, label VARCHAR(150) NOT NULL, rate VARCHAR(40) NOT NULL, note VARCHAR(60) DEFAULT '', sort INT DEFAULT 0) $t",
"CREATE TABLE IF NOT EXISTS brands (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, image VARCHAR(255) DEFAULT '', sort INT DEFAULT 0) $t",
"CREATE TABLE IF NOT EXISTS testimonials (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, role VARCHAR(160) DEFAULT '', body TEXT, sort INT DEFAULT 0) $t",
"CREATE TABLE IF NOT EXISTS posts (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(200) NOT NULL, slug VARCHAR(220) NOT NULL UNIQUE, excerpt VARCHAR(300) DEFAULT '', content MEDIUMTEXT, image VARCHAR(255) DEFAULT '', created DATETIME DEFAULT CURRENT_TIMESTAMP) $t",
"CREATE TABLE IF NOT EXISTS verify_docs (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150) NOT NULL, body VARCHAR(300) DEFAULT '', image VARCHAR(255) DEFAULT '', sort INT DEFAULT 0) $t",
"CREATE TABLE IF NOT EXISTS locations (id INT AUTO_INCREMENT PRIMARY KEY, state VARCHAR(80) NOT NULL, city VARCHAR(80) NOT NULL, slug VARCHAR(100) NOT NULL UNIQUE) $t",
"CREATE TABLE IF NOT EXISTS enquiries (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120), phone VARCHAR(40), email VARCHAR(160), product VARCHAR(200), message TEXT, created DATETIME DEFAULT CURRENT_TIMESTAMP) $t",
    ];
}

function catalog() {
    // [category name, short description, [ [product, short, specs] ... ], extra products shown in this category (by product name)]
    return [
['TMT & Construction Steel', 'TMT bars, rods, bolts and construction essentials', [
  ['TMT Bar', 'Thermo mechanically treated reinforcement bars for slabs, columns, beams and foundations.', "Grades: Fe 415, Fe 500, Fe 500D, Fe 550D, Fe 600\nSizes: 8 mm to 32 mm\nStandard: IS 1786\nStandard length: 12 m"],
  ['Dowel Bar', 'Plain round steel bars used to transfer load across joints in concrete pavements and slabs.', "Type: Plain round bar\nDiameter and length: As per project drawing\nUse: Concrete pavement and slab joints"],
  ['MS Round', 'Mild steel round bars for fabrication, machining, gates, grills and general engineering.', "Material: Mild steel\nShape: Round\nDiameter: As per requirement\nUse: Fabrication and general engineering"],
  ['Thread Rods', 'Fully threaded steel rods for anchoring, hanging and fastening work.', "Type: Fully threaded rod\nDiameter and length: As per requirement\nUse: Anchoring, hangers, fastening"],
  ['Foundation Bolts', 'Anchor bolts for fixing columns, machinery and structural bases to concrete foundations.', "Type: L, J and straight anchor bolts\nSize and length: As per drawing\nUse: Column bases, machinery, structures"],
]],
['Heavy Structure', 'Beams, channels, angles and rails for heavy builds', [
  ['H Beam', 'Wide flange beams for industrial sheds, warehouses, bridges and heavy structures.', "Shape: H section\nMaterial: Structural steel\nSize: As per requirement"],
  ['I Beam', 'Standard I section beams for floors, roofs and load bearing frames.', "Section: ISMB\nSizes: ISMB 100 to ISMB 600\nStandard: IS 808, IS 2062"],
  ['MS Channel', 'C section channels for frames, purlins, truck bodies and general fabrication.', "Section: ISMC\nSizes: ISMC 75 to ISMC 400\nStandard: IS 808, IS 2062"],
  ['MS Angle', 'Equal and unequal angles for towers, trusses, frames and support structures.', "Section: ISA\nTypes: Equal and unequal\nSizes: 20 x 20 mm and above\nStandard: IS 808, IS 2062"],
  ['MS Rail', 'Steel rails for crane tracks, sidings and industrial rail applications.', "Type: Steel rail\nSection: As per requirement\nUse: Crane tracks, sidings, industrial rail"],
]],
['Light & Medium Structure', 'Light sections and medium structurals', [
  ['Gate Channel', 'Light channels made for sliding gates and shutters.', "Type: Light channel\nUse: Gates and shutters\nSize: As per requirement"],
  ['Z Angle', 'Z shaped sections used in roofing frames and light structures.', "Shape: Z section\nUse: Purlins and light structures\nSize: As per requirement"],
  ['T Angle', 'T shaped sections used for frames, window and door work and light fabrication.', "Shape: T section\nUse: Frames, doors, windows, fabrication\nSize: As per requirement"],
  ['Slotted Angle', 'Pre punched angles for racks, shelving and quick assembled frames.', "Type: Slotted angle\nUse: Racks, shelving, light frames\nSize: As per requirement"],
  ['MS Flat', 'Flat bars for gates, grills, base plates, supports and general fabrication.', "Material: Mild steel\nShape: Flat\nWidth and thickness: As per requirement"],
  ['Bright Bar', 'Cold drawn bars with a smooth finish and close dimensional tolerance for machining.', "Type: Cold drawn bar\nShapes: Round, square, hexagon\nUse: Machining and precision parts"],
]],
['Pipes & Hollow Sections', 'MS pipes, square and rectangular hollow sections', [
  ['MS Pipe', 'Mild steel round pipes for structures, water lines, scaffolding and fabrication.', "Type: Black and ERW pipe\nStandard: IS 1239 (light, medium, heavy)\nSize: As per requirement"],
  ['MS Square Pipe', 'Square and rectangular hollow sections for frames, columns, gates and furniture.', "Shape: Square and rectangular\nStandard: IS 4923\nSize and thickness: As per requirement"],
  ['MS Strip', 'Steel strips for pipe making, fabrication and light engineering use.', "Material: Mild steel\nForm: Strip and slit coil\nWidth and thickness: As per requirement"],
]],
['Plates, Sheets & Roofing', 'Plates, sheets and roofing material', [
  ['MS Plate', 'Mild steel plates for base plates, tanks, machinery, bridges and heavy fabrication.', "Grade: IS 2062 E250\nThickness: As per requirement\nSize: Standard and custom sizes"],
  ['Cut Piece Plate', 'Plates cut to the size and shape you need, for fabrication and repair work.', "Material: Mild steel plate\nSize and shape: Cut to order\nUse: Base plates, flanges, repair work"],
  ['GC Sheet', 'Galvanised corrugated sheets for roofing and cladding.', "Type: Galvanised corrugated sheet\nStandard: IS 277\nUse: Roofing and cladding"],
  ['Deck Sheet', 'Profiled steel deck sheets used as permanent formwork in composite floors.', "Type: Profiled deck sheet\nUse: Composite slabs and floors\nThickness: As per requirement"],
  ['Profile Sheet', 'Profiled roofing and wall cladding sheets for sheds and industrial buildings.', "Type: Profiled roofing and cladding sheet\nUse: Sheds, factories, warehouses\nLength and thickness: As per requirement"],
]],
['Wire, Mesh & Fencing', 'Wires, weld mesh and fencing', [
  ['Wire Rod', 'Hot rolled wire rod coils used for drawing wire, nails and mesh.', "Form: Hot rolled coil\nUse: Wire drawing and manufacturing\nSize: As per requirement"],
  ['Binding Wire', 'Soft annealed wire for tying reinforcement bars on site.', "Type: Annealed binding wire\nUse: Tying reinforcement\nPacking: Coil or bundle"],
  ['Barbed Wire', 'Fencing wire with sharp barbs for boundaries, farms and security perimeters.', "Type: Barbed wire\nUse: Boundary and security fencing\nCoating: As per requirement"],
  ['HB Wire', 'Hard bright steel wire for fencing, binding and general purposes.', "Type: Hard bright wire\nUse: Fencing and general purposes\nGauge: As per requirement"],
  ['Weld Mesh', 'Welded wire mesh panels and rolls for fencing, reinforcement and cages.', "Type: Welded wire mesh\nForm: Panel and roll\nOpening and wire gauge: As per requirement"],
  ['Chainlink', 'Chainlink fencing for compounds, sports grounds, farms and plots.', "Type: Chainlink fence\nForm: Roll\nMesh size and wire gauge: As per requirement"],
]],
['Galvanised Products', 'Zinc coated wire and galvanising services', [
  ['GI Wire', 'Zinc coated wire for fencing, binding and outdoor use with better rust resistance.', "Type: Galvanised iron wire\nCoating: Zinc\nGauge: As per requirement"],
  ['Galvanizing & Fabrication', 'Fabricated steel items with hot dip galvanising for long outdoor life.', "Service: Fabrication and galvanising\nUse: Towers, structures, outdoor steel\nDetails: As per drawing"],
]],
['Scaffolding & Fabrication', 'Scaffolding, props and fabricated steel', [
  ['Scaffolding', 'Scaffolding pipes, props and fittings for construction access and shuttering support.', "Items: Pipes, props, couplers, base plates\nUse: Building and shuttering support\nSize: As per requirement"],
], ['Galvanizing & Fabrication', 'Foundation Bolts', 'Thread Rods', 'MS Flat', 'Slotted Angle']],
['Road Safety & Infrastructure', 'Crash barriers, poles and road steel', [
  ['Crash Barrier', 'W beam metal crash barrier systems for highways, flyovers and roadsides.', "Type: W beam crash barrier\nUse: Highways, flyovers, roadsides\nComponents: Beam, post, fasteners"],
], ['MS Rail', 'Foundation Bolts']],
['Fasteners & Small Steel Products', 'Nails, bolts and fittings', [
  ['MS Nails', 'Wire nails in common lengths for carpentry, packing and general construction.', "Type: Wire nail\nLength: As per requirement\nPacking: Loose and boxed"],
], ['Thread Rods', 'Foundation Bolts']],
['Raw Material & Semi-Finished Steel', 'Billets and semi-finished steel', [
  ['Billet', 'Steel billets for rolling mills producing bars, rods and sections.', "Type: Steel billet\nUse: Rolling mills\nSize and grade: As per requirement"],
], ['Wire Rod', 'MS Strip']],
    ];
}

function seed_data(PDO $pdo, $siteName, $adminUser, $adminPass) {
    $ins = function ($sql, $a) use ($pdo) { $pdo->prepare($sql)->execute($a); };
    $slugs = []; $sort = 1; $catIds = []; $prodIds = [];
    $u = function ($s) { return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $s), '-')); };
    foreach (catalog() as $c) {
        $slug = $u($c[0]);
        $ins('INSERT INTO categories (name, slug, short_desc, sort) VALUES (?,?,?,?)', [$c[0], $slug, $c[1], $sort++]);
        $catIds[$c[0]] = (int)$pdo->lastInsertId();
    }
    $ps = 1;
    foreach (catalog() as $c) {
        foreach ($c[2] as $p) {
            $slug = $u($p[0]);
            $desc = '<p>' . htmlspecialchars($p[1]) . '</p><p>Share the size, grade and quantity you need along with your delivery location, and we will send a written quotation.</p>';
            $ins('INSERT INTO products (category_id, name, slug, short_desc, description, specs, sort) VALUES (?,?,?,?,?,?,?)', [$catIds[$c[0]], $p[0], $slug, $p[1], $desc, $p[2], $ps++]);
            $prodIds[$p[0]] = (int)$pdo->lastInsertId();
        }
    }
    // extra category links
    $extra = [];
    foreach (catalog() as $c) {
        if (!empty($c[3])) foreach ($c[3] as $pn) $extra[$pn][] = $catIds[$c[0]];
    }
    foreach ($extra as $pn => $ids) {
        $ins('UPDATE products SET extra_cats = ? WHERE id = ?', [implode(',', $ids), $prodIds[$pn]]);
    }

    $set = [
        'site_name' => $siteName, 'tagline' => 'Steel supplier', 'phone' => '', 'whatsapp' => '', 'email' => '', 'address' => '',
        'gstin' => '', 'udyam' => '', 'hero_title' => $siteName,
        'hero_sub' => 'TMT bars, structural steel, pipes, plates, wire and more, supplied against written quotations.',
        'hero_image' => '', 'logo' => '', 'favicon' => '',
        'color_primary' => '#2d3a66', 'color_accent' => '#ee7330', 'font_heading' => 'Noto Serif', 'font_body' => 'Inter',
        'why1_t' => 'Genuine material', 'why1_d' => 'Steel supplied in the grade and size you ordered.',
        'why2_t' => 'Written quotations', 'why2_d' => 'Prices and terms shared in writing before you commit.',
        'why3_t' => 'Documented dispatch', 'why3_d' => 'Invoices and transport documents with every delivery.',
        'about_home' => 'We supply steel for construction, fabrication and industrial use. Tell us what you need and we will respond with a clear quotation.',
        'footer_about' => 'Steel supply for builders, fabricators and industry.',
        'facebook' => '', 'instagram' => '', 'youtube' => '', 'linkedin' => '', 'twitter' => '',
        'rates_updated' => '', 'rates_note' => 'Rates are indicative and change daily. Call or message for the current price.',
        'mail_to' => '',
    ];
    foreach ($set as $k => $v) $ins('INSERT INTO settings (k, v) VALUES (?, ?)', [$k, $v]);

    $ins('INSERT INTO admins (username, pass) VALUES (?, ?)', [$adminUser, password_hash($adminPass, PASSWORD_DEFAULT)]);

    $about = '<p>{site_name} is a steel supplier serving builders, contractors, fabricators and industrial buyers. We stock and supply TMT bars, structural sections, pipes, plates, sheets, wire and related products.</p><p>Our approach is simple. You tell us the product, size, grade and quantity. We reply with a written quotation, arrange dispatch and give you the documents that go with the material.</p><h2>What we supply</h2><p>Browse the full range on our <a href="/products">products page</a>. If you do not see a size or section you need, send an enquiry and we will check availability.</p><h2>Get in touch</h2><p>Call {phone} or write to {email}. You can also use the enquiry form on the contact page.</p>';
    $faq = '<details><summary>How do I get a quotation?</summary><p>Send the product, size, grade, quantity and delivery location through the enquiry form or on WhatsApp. We reply with a written quotation.</p></details><details><summary>Do you supply cut sizes?</summary><p>Plates and some sections can be supplied cut to size. Share your drawing or dimensions with the enquiry.</p></details><details><summary>Which documents come with the material?</summary><p>A tax invoice and transport documents accompany each dispatch. Test certificates can be requested at the time of enquiry, subject to the mill or brand.</p></details><details><summary>How are prices decided?</summary><p>Steel prices move with the market. The rate in your written quotation is valid for the period stated in it.</p></details><details><summary>Can I visit the yard or office?</summary><p>Yes. Contact us to confirm timings before you visit.</p></details>';
    $priv = '<p>This policy explains how {site_name} handles information you share through this website.</p><h2>Information we collect</h2><p>When you submit an enquiry we collect the name, phone number, email address and message you provide. Our server may also record standard technical data such as IP address and browser type for security and troubleshooting.</p><h2>How we use it</h2><p>We use your details to reply to your enquiry, prepare quotations and follow up on your order. We do not sell your information.</p><h2>Sharing</h2><p>We share information only where needed to fulfil your order, such as with transport partners, or where the law requires it.</p><h2>Cookies</h2><p>This website uses only the cookies needed for basic operation. If analytics or advertising tools are added later, this policy will be updated.</p><h2>Retention and your choices</h2><p>We keep enquiry records for as long as needed for business and legal purposes. To ask for correction or removal of your details, write to {email}.</p><h2>Contact</h2><p>{site_name}, {address}. Email {email}. Phone {phone}.</p>';
    $terms = '<p>These terms apply to your use of this website and to enquiries made through it. Orders are governed by the written quotation and invoice issued by {site_name}.</p><h2>Information on this website</h2><p>Product descriptions, sizes and specifications are for general guidance. Actual supply is according to the written quotation, and tolerances and weights follow the applicable standard and mill practice.</p><h2>Prices and rates</h2><p>Any rates shown on this website are indicative. Steel prices change frequently. A price is binding only when confirmed in a written quotation and only for the validity period stated in it.</p><h2>Orders and payment</h2><p>An order is accepted when we confirm it in writing. Payment terms are stated in the quotation. Please verify our bank details with us directly before making any payment.</p><h2>Delivery</h2><p>Delivery timelines are estimates. Freight, unloading and taxes are as stated in the quotation. Risk passes as set out in the invoice terms.</p><h2>Claims</h2><p>Report any shortage or damage at the time of delivery and in writing within the period stated on the invoice.</p><h2>Limitation of liability</h2><p>To the extent allowed by law, our liability is limited to the value of the material supplied under the relevant invoice.</p><h2>Governing law</h2><p>These terms are governed by the laws of India. Disputes are subject to the courts at the location of our registered office.</p><h2>Contact</h2><p>{site_name}, {address}. Email {email}. Phone {phone}.</p>';
    $pg = [
        ['About Us', 'about', 'About ' . $siteName, $about],
        ['FAQs', 'faqs', 'Frequently asked questions about ordering steel', $faq],
        ['Privacy Policy', 'privacy-policy', 'Privacy policy', $priv],
        ['Terms and Conditions', 'terms-and-conditions', 'Terms and conditions', $terms],
    ];
    foreach ($pg as $p) $ins('INSERT INTO pages (title, slug, meta_desc, content) VALUES (?,?,?,?)', [$p[0], $p[1], $p[2], $p[3]]);

    $hm = [['Home', '/'], ['Live Rate', '/rates'], ['Products', '/products'], ['About Us', '/about'], ['PAN India', '/areas'], ['Verify Before You Pay', '/verify-before-you-pay']];
    foreach ($hm as $i => $m) $ins('INSERT INTO menu_items (location, label, link, sort) VALUES (?,?,?,?)', ['header', $m[0], $m[1], $i + 1]);
    $mm = [['Blog', '/blog'], ['FAQs', '/faqs'], ['Weight Calculator', '/weight-calculator'], ['Contact', '/contact']];
    foreach ($mm as $i => $m) $ins('INSERT INTO menu_items (location, label, link, sort) VALUES (?,?,?,?)', ['more', $m[0], $m[1], $i + 1]);
    $fm = [['Home', '/'], ['About Us', '/about'], ['PAN India', '/areas'], ['Verify Before You Pay', '/verify-before-you-pay'], ['Contact', '/contact'],
        ['Weight Calculator', '/weight-calculator'], ['FAQs', '/faqs'], ['Blog', '/blog'], ['Privacy Policy', '/privacy-policy'], ['Terms and Conditions', '/terms-and-conditions']];
    foreach ($fm as $i => $m) $ins('INSERT INTO menu_items (location, label, link, sort) VALUES (?,?,?,?)', ['footer', $m[0], $m[1], $i + 1]);

    $vd = [
        ['Cancelled Cheque', 'Confirms the bank account you pay into is the genuine business account.'],
        ['Latest GST Invoice', 'Shows an active GST registration and a real, compliant business.'],
        ['LR Copy of a Recent Dispatch', 'A lorry receipt from a recent shipment as proof of actual supply.'],
        ['Weighbridge Slip', 'Third party weighment so you receive the weight you pay for.'],
        ['Written Quotation with Terms', 'Documented pricing with terms stated up front.'],
        ['Registration Certificates', 'GST, Udyam and any quality certificates the business holds.'],
    ];
    foreach ($vd as $i => $d) $ins('INSERT INTO verify_docs (title, body, sort) VALUES (?,?,?)', [$d[0], $d[1], $i + 1]);

    foreach (['Raipur', 'Bhilai', 'Durg', 'Bilaspur', 'Raigarh', 'Korba'] as $city)
        $ins('INSERT INTO locations (state, city, slug) VALUES (?,?,?)', ['Chhattisgarh', $city, $u($city)]);
}

function migrate_v2() {
    $t = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';
    db()->exec("CREATE TABLE IF NOT EXISTS home_sections (id INT AUTO_INCREMENT PRIMARY KEY, kind VARCHAR(20) NOT NULL, eyebrow VARCHAR(120) DEFAULT '', title VARCHAR(200) DEFAULT '', body TEXT, image VARCHAR(255) DEFAULT '', btn_text VARCHAR(60) DEFAULT '', btn_link VARCHAR(255) DEFAULT '', style VARCHAR(10) DEFAULT 'light', side VARCHAR(6) DEFAULT 'right', sort INT DEFAULT 0, active TINYINT DEFAULT 1) $t");
    db()->exec("CREATE TABLE IF NOT EXISTS section_items (id INT AUTO_INCREMENT PRIMARY KEY, section_id INT NOT NULL, title VARCHAR(200) DEFAULT '', body TEXT, image VARCHAR(255) DEFAULT '', link VARCHAR(255) DEFAULT '', sort INT DEFAULT 0, KEY(section_id)) $t");
    if (!(int)db()->query('SELECT COUNT(*) FROM home_sections')->fetchColumn()) {
        // kind, eyebrow, title, body, button text, button link, background, image side, items
        $secs = [
            ['legal', '', '', '', '', '', 'light', 'right', []],
            ['rates', 'Live rate', 'Current basic rates', '', '', '', 'alt', 'right', []],
            ['about', 'About us', '', '', 'Read more about us', '/about', 'light', 'right', []],
            ['categories', 'Our products', 'Steel product range', '', 'All products', '/products', 'alt', 'right', []],
            ['steps', 'How it works', 'How to place an order', 'Four simple steps from enquiry to delivery.', '', '', 'light', 'right', [
                ['Send your requirement', 'Share the product, size, grade, quantity and delivery location by form, call or WhatsApp.'],
                ['Get a written quotation', 'We reply with rate, tax, freight and terms in writing.'],
                ['Verify our documents', 'Check our GST, bank and dispatch papers before you pay.'],
                ['Dispatch and delivery', 'Material is loaded, weighed and sent with a GST invoice.']]],
            ['cards', 'Who we supply', 'Steel for every kind of project', 'Tell us what you are building and we will suggest the right sections and grades.', '', '', 'alt', 'right', [
                ['Construction contractors', 'Reinforcement bars, sections and plates for site work.'],
                ['Fabricators and workshops', 'Pipes, flats, angles and sheets for your jobs.'],
                ['Infrastructure projects', 'Rails, barriers, anchor bolts and heavy sections.'],
                ['Dealers and traders', 'Regular supply of popular grades in bulk.']]],
            ['banner', '', 'Need steel for a project?', 'Send your list of items, sizes and quantity. We reply with a written quotation.', 'Get a quote', '/contact', 'dark', 'right', []],
            ['verify', 'Buy with confidence', 'Verify before you pay', 'Fake firms and wrong bank accounts are a real risk in steel trading. Ask any supplier for these documents. We share ours openly.', 'See all documents', '/verify-before-you-pay', 'light', 'right', []],
            ['gallery', 'Our stock', 'Inside our stock yard', 'Photos of our material and stock.', '', '', 'alt', 'right', []],
            ['brands', '', 'Brands we deal in', '', '', '', 'light', 'right', []],
            ['testimonials', '', 'What customers say', '', '', '', 'alt', 'right', []],
            ['faq', 'Questions', 'Frequently asked questions', '', '', '', 'light', 'right', [
                ['How do I get a quotation?', 'Send the product, size, quantity and delivery location through the enquiry form, call or WhatsApp. A written quotation follows.'],
                ['Can I buy cut sizes or small quantities?', 'Cut pieces are available for plates and several sections. Ask for the size you need.'],
                ['How is weight verified?', 'Loads can be weighed on a weighbridge and the slip shared with the invoice.'],
                ['Which payment details should I trust?', 'Pay only to the account on the written quotation and cancelled cheque. Confirm by call before transferring.']]],
            ['areas', 'Where we supply', 'Areas we serve', 'Ask us about delivery to your location.', 'All areas', '/areas', 'alt', 'right', []],
            ['blog', '', 'From the blog', '', 'All posts', '/blog', 'light', 'right', []],
            ['cta', '', 'Need a quotation?', 'Send the product, size, grade, quantity and delivery location.', 'Send enquiry', '/contact', 'dark', 'right', []],
        ];
        $si = db()->prepare('INSERT INTO home_sections (kind, eyebrow, title, body, btn_text, btn_link, style, side, sort, active) VALUES (?,?,?,?,?,?,?,?,?,1)');
        $ii = db()->prepare('INSERT INTO section_items (section_id, title, body, sort) VALUES (?,?,?,?)');
        foreach ($secs as $n => $x) {
            $si->execute([$x[0], $x[1], $x[2], $x[3], $x[4], $x[5], $x[6], $x[7], ($n + 1) * 10]);
            $id = (int)db()->lastInsertId();
            foreach ($x[8] as $j => $it) $ii->execute([$id, $it[0], $it[1], $j + 1]);
        }
    }
    set_setting('schema_v', '2');
}
