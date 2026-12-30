<?php

declare(strict_types=1);

namespace Trysac\SlugTransliterator;

/**
 * Transliteration tables for converting characters from Latin, Greek and Cyrillic scripts into ASCII.
 *
 * Provides a default mapping for generic transliteration and language-specific overrides (currently only German).
 */
final class LanguageRules
{
    /** @var array<string,string>|null */
    private static ?array $defaultMap = null;

    /** @var array<string,array<string,string>>|null */
    private static ?array $overrides = null;

    /**
     * Returns the full transliteration mapping for the given language.
     *
     * @param string|null $language language code or null for the default mapping
     *
     * @return array<string,string> associative array where keys are UTF-8 characters, or a letter followed by one combining mark, and values are their transliterations (empty string means removal)
     */
    public static function mapping(?string $language = null): array
    {
        if (null === self::$defaultMap) {
            self::$defaultMap = self::buildDefaultMap();
            self::$overrides = [
                'de' => self::buildGermanOverrides(),
            ];
        }

        if (null === $language) {
            return self::$defaultMap;
        }

        $language = strtolower($language);
        if (!isset(self::$overrides[$language])) {
            return self::$defaultMap;
        }

        return array_merge(self::$defaultMap, self::$overrides[$language]);
    }

    /**
     * Builds the default transliteration map.
     *
     * @return array<string,string>
     */
    private static function buildDefaultMap(): array
    {
        $map = [];

        // Latin-1 Supplement
        $map = array_merge($map, [
            'À' => 'a', 'Á' => 'a', 'Â' => 'a', 'Ã' => 'a', 'Ä' => 'a', 'Å' => 'a',
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a',
            'Æ' => 'ae', 'æ' => 'ae',
            'Ç' => 'c', 'ç' => 'c',
            'È' => 'e', 'É' => 'e', 'Ê' => 'e', 'Ë' => 'e',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'Ì' => 'i', 'Í' => 'i', 'Î' => 'i', 'Ï' => 'i',
            'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
            'Ð' => 'd', 'ð' => 'd',
            'Ñ' => 'n', 'ñ' => 'n',
            'Ò' => 'o', 'Ó' => 'o', 'Ô' => 'o', 'Õ' => 'o', 'Ö' => 'o',
            'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'Ø' => 'o', 'ø' => 'o',
            'Ù' => 'u', 'Ú' => 'u', 'Û' => 'u', 'Ü' => 'u',
            'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
            'Ý' => 'y', 'ý' => 'y', 'ÿ' => 'y',
            'Þ' => 'th', 'þ' => 'th',
            'ß' => 'ss',
        ]);

        // Latin Extended-A (partial)
        $map = array_merge($map, [
            'Ā' => 'a','ā' => 'a','Ă' => 'a','ă' => 'a','Ą' => 'a','ą' => 'a',
            'Ć' => 'c','ć' => 'c','Ĉ' => 'c','ĉ' => 'c','Ċ' => 'c','ċ' => 'c','Č' => 'c','č' => 'c',
            'Ď' => 'd','ď' => 'd','Đ' => 'd','đ' => 'd',
            'Ē' => 'e','ē' => 'e','Ĕ' => 'e','ĕ' => 'e','Ė' => 'e','ė' => 'e','Ę' => 'e','ę' => 'e','Ě' => 'e','ě' => 'e',
            'Ĝ' => 'g','ĝ' => 'g','Ğ' => 'g','ğ' => 'g','Ġ' => 'g','ġ' => 'g','Ģ' => 'g','ģ' => 'g',
            'Ĥ' => 'h','ĥ' => 'h','Ħ' => 'h','ħ' => 'h',
            'Ĩ' => 'i','ĩ' => 'i','Ī' => 'i','ī' => 'i','Ĭ' => 'i','ĭ' => 'i','Į' => 'i','į' => 'i','İ' => 'i','ı' => 'i',
            'Ĳ' => 'ij','ĳ' => 'ij',
            'Ĵ' => 'j','ĵ' => 'j',
            'Ķ' => 'k','ķ' => 'k','ĸ' => 'k',
            'Ĺ' => 'l','ĺ' => 'l','Ļ' => 'l','ļ' => 'l','Ľ' => 'l','ľ' => 'l','Ŀ' => 'l','ŀ' => 'l','Ł' => 'l','ł' => 'l',
            'Ń' => 'n','ń' => 'n','Ņ' => 'n','ņ' => 'n','Ň' => 'n','ň' => 'n','ŉ' => 'n','Ŋ' => 'ng','ŋ' => 'ng',
            'Ō' => 'o','ō' => 'o','Ŏ' => 'o','ŏ' => 'o','Ő' => 'o','ő' => 'o',
            'Œ' => 'oe','œ' => 'oe',
            'Ŕ' => 'r','ŕ' => 'r','Ŗ' => 'r','ŗ' => 'r','Ř' => 'r','ř' => 'r',
            'Ś' => 's','ś' => 's','Ŝ' => 's','ŝ' => 's','Ş' => 's','ş' => 's','Š' => 's','š' => 's',
            'Ţ' => 't','ţ' => 't','Ť' => 't','ť' => 't','Ŧ' => 't','ŧ' => 't',
            'Ũ' => 'u','ũ' => 'u','Ū' => 'u','ū' => 'u','Ŭ' => 'u','ŭ' => 'u','Ů' => 'u','ů' => 'u','Ű' => 'u','ű' => 'u','Ų' => 'u','ų' => 'u',
            'Ŵ' => 'w','ŵ' => 'w',
            'Ŷ' => 'y','ŷ' => 'y','Ÿ' => 'y',
            'Ź' => 'z','ź' => 'z','Ż' => 'z','ż' => 'z','Ž' => 'z','ž' => 'z',
        ]);

        // Greek
        $map = array_merge($map, [
            'Α' => 'a','α' => 'a','ά' => 'a','Ά' => 'a',
            'Β' => 'b','β' => 'b',
            'Γ' => 'g','γ' => 'g',
            'Δ' => 'd','δ' => 'd',
            'Ε' => 'e','ε' => 'e','έ' => 'e','Έ' => 'e',
            'Ζ' => 'z','ζ' => 'z',
            'Η' => 'i','η' => 'i','ή' => 'i','Ή' => 'i',
            'Θ' => 'th','θ' => 'th',
            'Ι' => 'i','ι' => 'i','ί' => 'i','Ί' => 'i','ϊ' => 'i','ΐ' => 'i','Ϊ' => 'i',
            'Κ' => 'k','κ' => 'k',
            'Λ' => 'l','λ' => 'l',
            'Μ' => 'm','μ' => 'm',
            'Ν' => 'n','ν' => 'n',
            'Ξ' => 'x','ξ' => 'x',
            'Ο' => 'o','ο' => 'o','ό' => 'o','Ό' => 'o',
            'Π' => 'p','π' => 'p',
            'Ρ' => 'r','ρ' => 'r',
            'Σ' => 's','σ' => 's','ς' => 's',
            'Τ' => 't','τ' => 't',
            'Υ' => 'y','υ' => 'y','ύ' => 'y','Ύ' => 'y','ϋ' => 'y','ΰ' => 'y','Ϋ' => 'y',
            'Φ' => 'f','φ' => 'f',
            'Χ' => 'ch','χ' => 'ch',
            'Ψ' => 'ps','ψ' => 'ps',
            'Ω' => 'o','ω' => 'o','ώ' => 'o','Ώ' => 'o',
        ]);

        // Cyrillic
        $map = array_merge($map, [
            'А' => 'a','а' => 'a',
            'Б' => 'b','б' => 'b',
            'В' => 'v','в' => 'v',
            'Г' => 'g','г' => 'g',
            'Д' => 'd','д' => 'd',
            'Е' => 'e','е' => 'e',
            'Ё' => 'e','ё' => 'e',
            'Ж' => 'zh','ж' => 'zh',
            'З' => 'z','з' => 'z',
            'И' => 'i','и' => 'i',
            'Й' => 'y','й' => 'y',
            'К' => 'k','к' => 'k',
            'Л' => 'l','л' => 'l',
            'М' => 'm','м' => 'm',
            'Н' => 'n','н' => 'n',
            'О' => 'o','о' => 'o',
            'П' => 'p','п' => 'p',
            'Р' => 'r','р' => 'r',
            'С' => 's','с' => 's',
            'Т' => 't','т' => 't',
            'У' => 'u','у' => 'u',
            'Ф' => 'f','ф' => 'f',
            'Х' => 'h','х' => 'h',
            'Ц' => 'ts','ц' => 'ts',
            'Ч' => 'ch','ч' => 'ch',
            'Ш' => 'sh','ш' => 'sh',
            'Щ' => 'sch','щ' => 'sch',
            'Ъ' => '','ъ' => '',
            'Ы' => 'y','ы' => 'y',
            'Ь' => '','ь' => '',
            'Э' => 'e','э' => 'e',
            'Ю' => 'yu','ю' => 'yu',
            'Я' => 'ya','я' => 'ya',
            // Ukrainian and Belarusian
            'Ґ' => 'g','ґ' => 'g',
            'Є' => 'ye','є' => 'ye',
            'І' => 'i','і' => 'i',
            'Ї' => 'i','ї' => 'i',
            'Ў' => 'u','ў' => 'u',
            // Serbian and Macedonian
            'Ђ' => 'dj','ђ' => 'dj',
            'Ѓ' => 'g','ѓ' => 'g',
            'Ѕ' => 'dz','ѕ' => 'dz',
            'Ј' => 'j','ј' => 'j',
            'Љ' => 'lj','љ' => 'lj',
            'Њ' => 'nj','њ' => 'nj',
            'Ћ' => 'c','ћ' => 'c',
            'Ќ' => 'k','ќ' => 'k',
            'Џ' => 'dz','џ' => 'dz',
            'Ѐ' => 'e','ѐ' => 'e',
            'Ѝ' => 'i','ѝ' => 'i',
        ]);

        // Latin Extended-B
        $map = array_merge($map, self::expand([
            'a' => 'ǍǎǞǟǠǡǺǻȀȁȂȃȦȧ',
            'ae' => 'ǢǣǼǽ',
            'e' => 'ȄȅȆȇȨȩ',
            'g' => 'ǦǧǴǵ',
            'h' => 'Ȟȟ',
            'i' => 'ǏǐȈȉȊȋ',
            'j' => 'ǰ',
            'k' => 'Ǩǩ',
            'n' => 'Ǹǹ',
            'o' => 'ƠơǑǒǪǫǬǭǾǿȌȍȎȏȪȫȬȭȮȯȰȱ',
            'r' => 'ȐȑȒȓ',
            's' => 'Șș',
            't' => 'Țț',
            'u' => 'ƯưǓǔǕǖǗǘǙǚǛǜȔȕȖȗ',
            'y' => 'Ȳȳ',
        ]));

        // Latin Extended Additional, including Vietnamese
        $map = array_merge($map, self::expand([
            'a' => 'ḀḁẠạẢảẤấẦầẨẩẪẫẬậẮắẰằẲẳẴẵẶặ',
            'b' => 'ḂḃḄḅḆḇ',
            'c' => 'Ḉḉ',
            'd' => 'ḊḋḌḍḎḏḐḑḒḓ',
            'e' => 'ḔḕḖḗḘḙḚḛḜḝẸẹẺẻẼẽẾếỀềỂểỄễỆệ',
            'f' => 'Ḟḟ',
            'g' => 'Ḡḡ',
            'h' => 'ḢḣḤḥḦḧḨḩḪḫẖ',
            'i' => 'ḬḭḮḯỈỉỊị',
            'k' => 'ḰḱḲḳḴḵ',
            'l' => 'ḶḷḸḹḺḻḼḽ',
            'm' => 'ḾḿṀṁṂṃ',
            'n' => 'ṄṅṆṇṈṉṊṋ',
            'o' => 'ṌṍṎṏṐṑṒṓỌọỎỏỐốỒồỔổỖỗỘộỚớỜờỞởỠỡỢợ',
            'p' => 'ṔṕṖṗ',
            'r' => 'ṘṙṚṛṜṝṞṟ',
            's' => 'ṠṡṢṣṤṥṦṧṨṩ',
            't' => 'ṪṫṬṭṮṯṰṱẗ',
            'u' => 'ṲṳṴṵṶṷṸṹṺṻỤụỦủỨứỪừỬửỮữỰự',
            'v' => 'ṼṽṾṿ',
            'w' => 'ẀẁẂẃẄẅẆẇẈẉẘ',
            'x' => 'ẊẋẌẍ',
            'y' => 'ẎẏẙỲỳỴỵỶỷỸỹ',
            'z' => 'ẐẑẒẓẔẕ',
        ]));

        // Greek Extended (polytonic)
        $map = array_merge($map, self::expand([
            'a' => 'ἀἁἂἃἄἅἆἇἈἉἊἋἌἍἎἏὰᾀᾁᾂᾃᾄᾅᾆᾇᾈᾉᾊᾋᾌᾍᾎᾏᾰᾱᾲᾳᾴᾶᾷᾸᾹᾺᾼ',
            'e' => 'ἐἑἒἓἔἕἘἙἚἛἜἝὲῈ',
            'i' => 'ἠἡἢἣἤἥἦἧἨἩἪἫἬἭἮἯἰἱἲἳἴἵἶἷἸἹἺἻἼἽἾἿὴὶᾐᾑᾒᾓᾔᾕᾖᾗᾘᾙᾚᾛᾜᾝᾞᾟῂῃῄῆῇῊῌῐῑῒῖῗῘῙῚ',
            'o' => 'ὀὁὂὃὄὅὈὉὊὋὌὍὠὡὢὣὤὥὦὧὨὩὪὫὬὭὮὯὸὼᾠᾡᾢᾣᾤᾥᾦᾧᾨᾩᾪᾫᾬᾭᾮᾯῲῳῴῶῷῸῺῼ',
            'r' => 'ῤῥῬ',
            'y' => 'ὐὑὒὓὔὕὖὗὙὛὝὟὺῠῡῢῦῧῨῩῪ',
        ]));

        // Letters that no accent rule covers
        $map = array_merge($map, [
            'ẞ' => 'ss', 'ſ' => 's', 'Ə' => 'e', 'ə' => 'e', 'ƒ' => 'f',
        ]);

        // A decomposed letter whose rule is not the one of its base letter
        $map = array_merge($map, [
            "И\u{0306}" => 'y', "и\u{0306}" => 'y',
        ]);

        // Combining diacritical marks (U+0300–U+036F) -> empty string
        for ($code = 0x0300; $code <= 0x036F; ++$code) {
            $map[self::codepointToUtf8($code)] = '';
        }

        return $map;
    }

    /**
     * Builds the German language overrides.
     *
     * @return array<string,string>
     */
    private static function buildGermanOverrides(): array
    {
        return [
            'Ä' => 'ae', 'ä' => 'ae',
            'Ö' => 'oe', 'ö' => 'oe',
            'Ü' => 'ue', 'ü' => 'ue',
            'ß' => 'ss', 'ẞ' => 'ss',
            // The same vowels written as a letter and a combining diaeresis
            "A\u{0308}" => 'ae', "a\u{0308}" => 'ae',
            "O\u{0308}" => 'oe', "o\u{0308}" => 'oe',
            "U\u{0308}" => 'ue', "u\u{0308}" => 'ue',
        ];
    }

    /**
     * Turns rows of "replacement => letters" into one entry per letter.
     *
     * @param array<string,string> $rows
     *
     * @return array<string,string>
     */
    private static function expand(array $rows): array
    {
        $map = [];
        foreach ($rows as $replacement => $letters) {
            foreach (self::letters($letters) as $letter) {
                $map[$letter] = $replacement;
            }
        }

        return $map;
    }

    /**
     * Splits valid UTF-8 text into characters without the mbstring extension.
     *
     * @return list<string>
     */
    private static function letters(string $text): array
    {
        $letters = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);

        return false === $letters ? [] : $letters;
    }

    /**
     * Converts a Unicode code point to its UTF-8 string representation.
     */
    private static function codepointToUtf8(int $codepoint): string
    {
        return html_entity_decode('&#' . $codepoint . ';', ENT_QUOTES, 'UTF-8');
    }
}
