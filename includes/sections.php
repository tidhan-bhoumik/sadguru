<?php
/* Home page sections. Each row of the home_sections table is rendered by render_section(). */
function sec_url($l) { return preg_match('~^(https?:|tel:|mailto:)~', $l) ? $l : url(ltrim($l, '/')); }
function sec_items($id) { return rows('SELECT * FROM section_items WHERE section_id = ? ORDER BY sort, id', [(int)$id]); }
function dly($i) { return ' style="--d:' . ($i * 80) . 'ms"'; }
function sec_open($s, $cls = '') {
    $bg = ['alt' => ' sec-alt', 'dark' => ' sec-dark'][$s['style']] ?? '';
    return '<section class="sec' . $bg . ($cls ? ' ' . $cls : '') . '" id="s' . (int)$s['id'] . '"><div class="wrap">';
}
function sec_close() { return '</div></section>'; }
function sec_btn($s, $cls = 'btn btn-primary') {
    return ($s['btn_text'] !== '' && $s['btn_link'] !== '') ? '<a class="' . $cls . '" href="' . e(sec_url($s['btn_link'])) . '">' . e($s['btn_text']) . '</a>' : '';
}
function sec_head($s, $dt = '') {
    $t = $s['title'] !== '' ? $s['title'] : $dt;
    $o = '<div class="sec-head rv"><div>';
    if ($s['eyebrow'] !== '') $o .= '<p class="eyebrow">' . e($s['eyebrow']) . '</p>';
    if ($t !== '') $o .= '<h2>' . e($t) . '</h2>';
    $o .= '</div>';
    if ($s['btn_text'] !== '' && $s['btn_link'] !== '') $o .= '<a class="link" href="' . e(sec_url($s['btn_link'])) . '">' . e($s['btn_text']) . ' ' . icon('arrow') . '</a>';
    $o .= '</div>';
    if ($s['body'] !== '') $o .= '<p class="lead rv">' . nl2br(e($s['body'])) . '</p>';
    return $o;
}
function stock($n) { return 'assets/img/stock/' . $n . '.jpg'; }
function stock_cycle($list, $i) { return stock($list[$i % count($list)]); }
function why_icon($i) { return icon(['shield', 'truck', 'tag', 'star', 'check'][$i % 5]); }
function sec_img($path, $alt = '') { return '<img src="' . e(img($path)) . '" alt="' . e($alt) . '" loading="lazy">'; }

function render_section($s, $n = 0) {
    $site = setting('site_name'); $k = $s['kind']; $o = '';
    switch ($k) {
    case 'legal':
        if (!setting('gstin') && !setting('udyam')) return '';
        return '<section class="legal"><div class="wrap"><strong>' . icon('shield') . 'Registered business</strong>'
            . (setting('gstin') ? '<span>GSTIN <b>' . e(setting('gstin')) . '</b></span>' : '')
            . (setting('udyam') ? '<span>Udyam <b>' . e(setting('udyam')) . '</b></span>' : '')
            . '<a href="' . e(url('verify-before-you-pay')) . '">Verify before you pay</a></div></section>';

    case 'rates':
        $rates = rows('SELECT * FROM rates ORDER BY sort, id');
        if (!$rates) return '';
        $o = sec_open($s) . sec_head($s, 'Current basic rates');
        if (setting('rates_updated')) $o .= '<p class="muted sm rv">Updated ' . e(setting('rates_updated')) . '</p>';
        $o .= '<div class="rate-grid">';
        foreach ($rates as $i => $r) $o .= '<div class="rate rv"' . dly($i) . '><span>' . e($r['label']) . '</span><b>&#8377; ' . e($r['rate']) . '</b>' . ($r['note'] ? '<em>' . e($r['note']) . '</em>' : '') . '</div>';
        $o .= '</div>';
        if (setting('rates_note')) $o .= '<p class="muted sm rv">' . e(setting('rates_note')) . '</p>';
        return $o . sec_close();

    case 'about': case 'split':
        $about = $k === 'about';
        $im = $s['image'] ?: ($about ? setting('about_image') : '');
        if (!$im) $im = stock($about ? 'yard-warehouse' : 'structure');
        $title = $s['title'] !== '' ? $s['title'] : ($about ? $site : '');
        $body = $s['body'] !== '' ? $s['body'] : ($about ? setting('about_home') : '');
        $pts = [];
        if ($about) { for ($i = 1; $i <= 3; $i++) if (setting("why{$i}_t")) $pts[] = [setting("why{$i}_t"), setting("why{$i}_d")]; }
        else foreach (sec_items($s['id']) as $it) $pts[] = [$it['title'], $it['body']];
        $o = sec_open($s) . '<div class="split' . ($s['side'] === 'left' ? ' flip' : '') . ($im ? '' : ' noimg') . '"><div class="split-t rv">';
        if ($s['eyebrow'] !== '') $o .= '<p class="eyebrow">' . e($s['eyebrow']) . '</p>';
        if ($title !== '') $o .= '<h2>' . e($title) . '</h2>';
        if ($body !== '') $o .= '<p>' . nl2br(e($body)) . '</p>';
        if ($pts) { $o .= '<ul class="tick why">'; foreach ($pts as $pi => $p) $o .= '<li class="rv"' . dly($pi + 1) . '>' . '<span class="why-i">' . why_icon($pi) . '</span><div><b>' . e($p[0]) . '</b><span>' . e($p[1]) . '</span></div></li>'; $o .= '</ul>'; }
        $o .= sec_btn($s) !== '' ? '<p class="mt">' . sec_btn($s) . '</p>' : '';
        $o .= '</div>';
        if ($im) $o .= '<figure class="frame rv" style="--d:120ms">' . sec_img($im, $title) . (setting('gstin') ? '<span class="frame-badge">' . icon('shield') . '<b>GST registered business</b></span>' : '') . '</figure>';
        return $o . '</div>' . sec_close();

    case 'categories':
        $o = sec_open($s) . sec_head($s, 'Steel product range') . '<div class="grid g4">';
        foreach (categories() as $i => $c) $o .= str_replace('class="card cat"', 'class="card cat rv"' . dly($i % 4), cat_card($c, $i));
        return $o . '</div>' . sec_close();

    case 'steps':
        $items = sec_items($s['id']);
        if (!$items) return '';
        $o = sec_open($s) . sec_head($s) . '<ol class="steps">';
        foreach ($items as $i => $it) $o .= '<li class="rv"' . dly($i) . '><span class="sn">' . ($i + 1) . '</span>' . sec_img($it['image'] ?: stock_cycle(['rods-stack', 'beams', 'channels', 'yard-sunset'], $i), $it['title']) . '<h3>' . e($it['title']) . '</h3><p>' . e($it['body']) . '</p></li>';
        return $o . '</ol>' . sec_close();

    case 'cards':
        $items = sec_items($s['id']);
        if (!$items) return '';
        $c = count($items); $anyImg = false;
        foreach ($items as $it) if ($it['image']) $anyImg = true;
        $o = sec_open($s) . sec_head($s) . '<div class="grid ' . ($c == 2 ? 'g2' : ($c % 4 == 0 ? 'g4' : 'g3')) . '">';
        foreach ($items as $i => $it) {
            $tag = $it['link'] !== '' ? 'a href="' . e(sec_url($it['link'])) . '"' : 'div';
            $o .= '<' . $tag . ' class="fx rv' . ($anyImg ? '' : ' fx-bar') . '"' . dly($i % 4) . '>'
                . '<div class="fx-i">' . sec_img($it['image'] ?: stock_cycle(['structure', 'pipes', 'guardrail', 'tmt'], $i), $it['title']) . '</div>'
                . '<div class="fx-b"><h3>' . e($it['title']) . '</h3><p>' . e($it['body']) . '</p>' . ($it['link'] !== '' ? '<span class="more">Learn more ' . icon('arrow') . '</span>' : '') . '</div></' . ($it['link'] !== '' ? 'a' : 'div') . '>';
        }
        return $o . '</div>' . sec_close();

    case 'gallery':
        $items = array_filter(sec_items($s['id']), function ($x) { return $x['image'] !== ''; });
        if (!$items) return '';
        $o = sec_open($s) . sec_head($s) . '<div class="gal">';
        foreach (array_values($items) as $i => $it) $o .= '<a class="rv" href="' . e(img($it['image'])) . '" data-lb' . dly($i % 4) . '>' . sec_img($it['image'], $it['title']) . ($it['title'] !== '' ? '<span>' . e($it['title']) . '</span>' : '') . '</a>';
        return $o . '</div>' . sec_close();

    case 'banner':
        return '<section class="banner-s parallax" id="s' . (int)$s['id'] . '" style="background-image:url(' . e(img($s['image'] ?: stock('yard-sunset'))) . ')"><div class="wrap banner-in rv">'
            . ($s['eyebrow'] !== '' ? '<p class="eyebrow">' . e($s['eyebrow']) . '</p>' : '')
            . ($s['title'] !== '' ? '<h2>' . e($s['title']) . '</h2>' : '') . ($s['body'] !== '' ? '<p>' . nl2br(e($s['body'])) . '</p>' : '')
            . sec_btn($s, 'btn btn-accent') . '</div></section>';

    case 'verify':
        $o = sec_open($s) . sec_head($s, 'Verify before you pay') . '<div class="grid g3">';
        foreach (rows('SELECT * FROM verify_docs ORDER BY sort, id') as $i => $d)
            $o .= '<div class="card doc rv"' . dly($i % 3) . '>' . ($d['image'] ? sec_img($d['image'], $d['title']) : '') . '<h3>' . e($d['title']) . '</h3><p>' . e($d['body']) . '</p></div>';
        return $o . '</div>' . sec_close();

    case 'brands':
        $b = rows('SELECT * FROM brands ORDER BY sort, id');
        if (!$b) return '';
        $half = [];
        while (count($half) < 4) foreach ($b as $x) $half[] = $x;   /* fill at least one full frame of 4 */
        $mk = function ($x) {
            $logo = $x['image'] ? sec_img($x['image'], $x['name']) : '<b>' . e(mb_strtoupper(mb_substr($x['name'], 0, 1))) . '</b>';
            return '<div class="bm-i" title="' . e($x['name']) . '"><div class="bm-logo' . ($x['image'] ? '' : ' mono') . '">' . $logo . '</div><span class="bm-name">' . e($x['name']) . '</span></div>';
        };
        $o = sec_open($s) . sec_head($s, 'Brands we deal in') . '<div class="bm rv"><div class="bm-track" style="--dur:' . max(14, count($half) * 5) . 's">';
        foreach (array_merge($half, $half) as $x) $o .= $mk($x);
        return $o . '</div></div>' . sec_close();

    case 'testimonials':
        $t = rows('SELECT * FROM testimonials ORDER BY sort, id LIMIT 6');
        if (!$t) return '';
        $o = sec_open($s) . sec_head($s, 'What customers say') . '<div class="grid g3">';
        foreach ($t as $i => $x) $o .= '<blockquote class="card quote rv"' . dly($i % 3) . '><p>' . nl2br(e($x['body'])) . '</p><footer><b>' . e($x['name']) . '</b>' . ($x['role'] ? '<span>' . e($x['role']) . '</span>' : '') . '</footer></blockquote>';
        return $o . '</div>' . sec_close();

    case 'faq':
        $items = sec_items($s['id']);
        if (!$items) return '';
        $o = sec_open($s) . sec_head($s, 'Frequently asked questions') . '<div class="faq">';
        foreach ($items as $i => $it) $o .= '<details class="rv"' . dly($i) . '><summary>' . e($it['title']) . '</summary><p>' . nl2br(e($it['body'])) . '</p></details>';
        return $o . '</div>' . sec_close();

    case 'areas':
        $l = rows('SELECT * FROM locations ORDER BY state, city');
        if (!$l) return '';
        $o = sec_open($s) . sec_head($s, 'Areas we serve') . '<div class="chips rv">';
        foreach ($l as $x) $o .= '<a href="' . e(url('areas/' . $x['slug'])) . '">' . e($x['city']) . '</a>';
        return $o . '</div>' . sec_close();

    case 'blog':
        $p = rows('SELECT * FROM posts ORDER BY created DESC LIMIT 3');
        if (!$p) return '';
        $o = sec_open($s) . sec_head($s, 'From the blog') . '<div class="grid g3">';
        foreach ($p as $i => $x) $o .= str_replace('class="card post"', 'class="card post rv"' . dly($i), post_card($x));
        return $o . '</div>' . sec_close();

    case 'cta':
        $ph = setting('phone');
        return '<section class="cta"><div class="wrap rv"><div><h2>' . e($s['title'] !== '' ? $s['title'] : 'Need a quotation?') . '</h2><p>' . e($s['body'] !== '' ? $s['body'] : 'Send the product, size, grade, quantity and delivery location.') . '</p></div><div class="btns">'
            . '<a class="btn btn-accent" href="' . e(sec_url($s['btn_link'] !== '' ? $s['btn_link'] : '/contact')) . '">' . e($s['btn_text'] !== '' ? $s['btn_text'] : 'Send enquiry') . '</a>'
            . ($ph ? '<a class="btn btn-ghost" href="tel:' . e(preg_replace('/[^+\d]/', '', $ph)) . '">Call ' . e($ph) . '</a>' : '') . '</div></div></section>';
    }
    return '';
}
