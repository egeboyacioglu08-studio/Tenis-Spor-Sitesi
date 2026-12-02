<?php
/**
 * WordPress için başlangıç ayar dosyası.
 *
 * Bu dosya kurulum sırasında wp-config.php dosyasının oluşturulabilmesi için
 * kullanılır. İsterseniz bu dosyayı kopyalayıp, ismini "wp-config.php" olarak değiştirip,
 * değerleri girerek de kullanabilirsiniz.
 *
 * Bu dosya şu ayarları içerir:
 * 
 * * Veritabanı ayarları
 * * Gizli anahtarlar
 * * Veritabanı tablo ön eki
 * * ABSPATH
 * 
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Veritabanı ayarları - Bu bilgileri servis sağlayıcınızdan alabilirsiniz ** //
/** WordPress için kullanılacak veritabanının adı */
define( 'DB_NAME', 'spor' );

/** Veritabanı kullanıcısı */
define( 'DB_USER', 'root' );

/** Veritabanı parolası */
define( 'DB_PASSWORD', '' );

/** Veritabanı sunucusu */
define( 'DB_HOST', 'localhost' );

/** Yaratılacak tablolar için veritabanı karakter seti. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Veritabanı karşılaştırma tipi. Herhangi bir şüpheniz varsa bu değeri değiştirmeyin. */
define( 'DB_COLLATE', '' );

/**#@+
 * Eşsiz doğrulama anahtarları ve tuzlar.
 *
 * Her anahtar farklı bir karakter kümesi olmalı!
 * {@link http://api.wordpress.org/secret-key/1.1/salt WordPress.org secret-key service} servisini kullanarak yaratabilirsiniz.
 * 
 * Çerezleri geçersiz kılmak için istediğiniz zaman bu değerleri değiştirebilirsiniz.
 * Bu tüm kullanıcıların tekrar giriş yapmasını gerektirecektir.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'd]jg-Llvy-:bZ?g}C[?|g C;6a%F+q[h*PEa?#t.KzV#<*ow_iJZcpuQUHok*+pi' );
define( 'SECURE_AUTH_KEY',  'jt2NBlfq7kP?rv6YLpHo}[P;[!!nkL{OA@kPc]])3d,?7X-Fb(})B|<nxjDPDg&X' );
define( 'LOGGED_IN_KEY',    'Q<tJmj7@q9%5pUtzi>u)p%b6 w{qn9j/hc^-#J|}G{C)J7Te5X77qXQC(#@LnI<S' );
define( 'NONCE_KEY',        'Po_g_dn0LX#Nuw<okHy#4lYZw,I,cs=L6[%ypjMZ3{5aFe($M~pHMf|`yPiE=#-a' );
define( 'AUTH_SALT',        'yk8@A-]pDy;gKq!46hQi:u5>r!J-1g@ct0x3QbL<4yz~ ,FV#W|bwY`0s=z0tFE^' );
define( 'SECURE_AUTH_SALT', ']URNWV@Rj8U}]P:y F,Xsf~V.E233#XKJGPTTTfY%5vhgG8`67! zfbfbSSS*0uK' );
define( 'LOGGED_IN_SALT',   'iv^ ^kxf;8h =55oFvR`fw+Bysr~E.~WJ_2z;;0SvYM0lp4[(/LbXA(t{J(0MFeq' );
define( 'NONCE_SALT',       'BK[zxo}E]9bYu7nm0@lUcjD!b?YDBA6OG$[`>}D[qV?$:ryPv||1kT?CubB%8^v]' );

/**#@-*/

/**
 * WordPress veritabanı tablo ön eki.
 *
 * Tüm kurulumlara ayrı bir önek vererek bir veritabanına birden fazla kurulum yapabilirsiniz.
 * Sadece rakamlar, harfler ve alt çizgi lütfen.
 *
 * Kurulum sırasında veritabanı tabloları belirtilen önek ile oluşturulur. 
 * WordPress kurulduktan sonra bu değeri değiştirmek, sitenin kurulmamış
 * olduğunu düşünmesine neden olur.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * Geliştiriciler için: WordPress hata ayıklama modu.
 *
 * Bu değeri true olarak ayarlayıp geliştirme sırasında hataların ekrana
 * basılmasını sağlayabilirsiniz. Tema ve eklenti geliştiricilerinin geliştirme
 * aşamasında WP_DEBUG kullanmalarını önemle tavsiye ederiz.
 * 
 * Hata ayıklama için kullanabilecek diğer sabitler ile ilgili daha fazla bilgiyi
 * belgelerden edinebilirsiniz.
 * 
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Her türlü özel değeri bu satı ile "Hepsi bu kadar" yazan satır arasına ekleyebilirsiniz. */



/* Hepsi bu kadar. Mutlu bloglamalar! */

/** WordPress dizini için mutlak yol. */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/** WordPress değişkenlerini ve yollarını kurar. */
require_once ABSPATH . 'wp-settings.php';