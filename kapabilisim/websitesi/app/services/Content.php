<?php
/**
 * Veritabanındaki içeriklere erişim (planlar, SSS, referanslar).
 */
final class Content
{
    /** Grup: web | maintenance | seo */
    public static function plans(string $group): array
    {
        return Database::all('SELECT * FROM plans WHERE grp = ? AND is_active = 1 ORDER BY sort, id', [$group]);
    }

    public static function plan(string $code): ?array
    {
        return Database::one('SELECT * FROM plans WHERE code = ?', [$code]);
    }

    /** Sayfanın o dildeki soruları */
    public static function faqs(string $pageKey, ?string $lang = null): array
    {
        return Database::all(
            'SELECT * FROM faqs WHERE page_key = ? AND lang = ? AND is_active = 1 AND question <> \'\' ORDER BY sort, id',
            [$pageKey, $lang ?? Lang::current()]
        );
    }

    public static function references(?int $limit = null, bool $homeOnly = false): array
    {
        $sql = 'SELECT * FROM site_references WHERE is_active = 1' . ($homeOnly ? ' AND show_home = 1' : '') . ' ORDER BY sort, id';
        if ($limit) {
            $sql .= ' LIMIT ' . (int) $limit;
        }
        return Database::all($sql);
    }

    /** Yayındaki blog yazıları. İngilizcede yalnızca çevirisi olanlar. */
    public static function posts(?int $limit = null): array
    {
        $sql = "SELECT * FROM posts WHERE status = 'published' AND published_at <= NOW()";
        if (Lang::is('en')) {
            $sql .= " AND title_en <> '' AND slug_en IS NOT NULL AND slug_en <> ''";
        }
        $sql .= ' ORDER BY published_at DESC, id DESC';
        if ($limit) {
            $sql .= ' LIMIT ' . (int) $limit;
        }
        return Database::all($sql);
    }

    /** Yayındaki yazı. $draftsToo: admin önizlemesi için taslakları da getir */
    public static function post(string $slug, bool $draftsToo = false): ?array
    {
        $col = Lang::is('en') ? 'slug_en' : 'slug_tr';
        $where = $draftsToo ? '' : " AND status = 'published' AND published_at <= NOW()";
        return Database::one("SELECT * FROM posts WHERE $col = ?$where", [$slug]);
    }

    /** Planın fiyat metni: "25.000 TL" / "45.000 TL'den başlayan" / "from 45,000 TRY" */
    public static function priceLabel(array $plan): array
    {
        $price  = money($plan['price']);
        $prefix = '';
        $suffix = '';
        if ((int) $plan['price_from'] === 1) {
            if (Lang::is('en')) {
                $prefix = 'from ';
            } else {
                $suffix = "'den başlayan";
            }
        }
        return ['prefix' => $prefix, 'price' => $price, 'suffix' => $suffix, 'period' => Lang::field($plan, 'period')];
    }
}
