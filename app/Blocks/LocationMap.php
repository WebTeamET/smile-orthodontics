<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/location-map: a live Google map (iframe embed, no API key) across the band with a Blue 1
 * card on top: office name, address, phone, email and Google Business Profile link.
 * Figma: Contact Us - Barrington Office "Section 2 (maps section)" (2:22784). Not in smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class LocationMap
{
    public static function attributes(): array
    {
        return [
            'title' => ['type' => 'string', 'default' => 'Barrington Office'],
            'address' => ['type' => 'string', 'default' => '147 County Rd. Barrington, RI 02806'],
            'phone' => ['type' => 'string', 'default' => '(401) 245-2626'],
            'email' => ['type' => 'string', 'default' => 'team@smileorthodontics.com'],
            'profileText' => ['type' => 'string', 'default' => 'Google Business Profile'],
            'profileUrl' => ['type' => 'string', 'default' => 'https://maps.google.com/?cid=15336868101439023578'],
            // What the map shows (a place name + address finds the practice's own pin); empty = the address.
            'mapQuery' => ['type' => 'string', 'default' => 'smile Orthodontics, 147 County Rd, Barrington, RI 02806'],
            'zoom' => ['type' => 'number', 'default' => 16],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $address = trim(wp_strip_all_tags((string) $a['address']));
        $query = trim((string) $a['mapQuery']) ?: $address;
        $phone = trim(wp_strip_all_tags((string) $a['phone']));
        $email = sanitize_email((string) $a['email']);

        return view('blocks.location-map', [
            'title' => $a['title'],
            'address' => $address,
            'addressUrl' => $query ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query) : '',
            'phone' => $phone,
            'phoneUrl' => $phone ? 'tel:+1'.substr(preg_replace('/\D/', '', $phone), -10) : '',
            'email' => $email,
            'profileText' => trim(wp_strip_all_tags((string) $a['profileText'])),
            'profileUrl' => Branding::href(trim((string) $a['profileUrl'])),
            'mapUrl' => self::mapUrl($query, (string) $a['profileUrl'], (int) $a['zoom']),
            'className' => $a['className'] ?? '',
        ])->render();
    }

    /**
     * Google's keyless embed ("output=embed"; the iframe is lazy, so it only loads near the viewport).
     * With the Business Profile's ID (cid, read from its link) Google draws its red pin labelled with
     * the practice's name, as in Figma; a text search ("smile Orthodontics, 147 County Rd…") only
     * shows the place's small icon, with no pin. The text search is the fallback when the link has no ID.
     */
    public static function mapUrl(string $query, string $profileUrl, int $zoom): string
    {
        $cid = self::placeCid($profileUrl);
        if (! $cid && $query === '') {
            return '';
        }

        return 'https://www.google.com/maps?'.http_build_query([
            ...($cid ? ['cid' => $cid] : ['q' => $query]),
            'z' => max(3, min(20, $zoom ?: 16)),
            'output' => 'embed',
        ]);
    }

    /**
     * The place's ID from a Google Maps link: "?cid=123…" (Barrington, Portsmouth) or the hex pair
     * "0x…:0x…" in a /maps/place/ link's data, whose second half is the ID (Swansea).
     */
    private static function placeCid(string $url): ?string
    {
        if (preg_match('/[?&]cid=(\d+)/', $url, $match)) {
            return $match[1];
        }

        if (preg_match('/0x[0-9a-f]+:0x([0-9a-f]+)/i', $url, $match)) {
            return self::hexToDecimal($match[1]);
        }

        return null;
    }

    /** Hex to decimal as a string: IDs can be above PHP's integer range (Barrington's is over 2^63). */
    private static function hexToDecimal(string $hex): string
    {
        $decimal = '0';
        foreach (str_split(strtolower($hex)) as $digit) {
            // $decimal = $decimal × 16 + digit, one decimal digit at a time from the right.
            $carry = hexdec($digit);
            $next = '';
            for ($i = strlen($decimal) - 1; $i >= 0; $i--) {
                $n = (int) $decimal[$i] * 16 + $carry;
                $next = ($n % 10).$next;
                $carry = intdiv($n, 10);
            }
            $decimal = ltrim(($carry ?: '').$next, '0') ?: '0';
        }

        return $decimal;
    }
}
