<?php
/**
 * Görsel yükleme. Dosyalar assets/uploads/<klasör>/ altına rastgele adla kaydedilir.
 *
 * Güvenlik: dosya türü uzantıdan değil içerikten (finfo + getimagesize) anlaşılır,
 * yalnızca JPG, PNG, WebP kabul edilir (favicon için ICO da). GD eklentisi açıksa görsel
 * yeniden kodlanır: içine gömülü olabilecek zararlı veri ve EXIF/konum bilgisi atılır,
 * büyük görseller küçültülür. assets/uploads içinde PHP çalıştırılması .htaccess ile kapalıdır.
 */
final class Upload
{
    public const MAX_BYTES = 5 * 1024 * 1024;

    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /** Klasörün diskteki yolu */
    public static function dir(string $folder): string
    {
        return App::root('assets/uploads/' . preg_replace('/[^a-z0-9_-]/', '', $folder));
    }

    /** Görselin site adresi: Upload::url('references', 'ab12.webp') */
    public static function url(string $folder, string $file): string
    {
        return $file === '' ? '' : asset('uploads/' . $folder . '/' . rawurlencode($file));
    }

    /** Tam adres (og:image, JSON-LD için) */
    public static function absoluteUrl(string $folder, string $file): string
    {
        return $file === '' ? '' : absolute_url('/assets/uploads/' . $folder . '/' . rawurlencode($file));
    }

    /** Bu alana dosya seçilmiş mi */
    public static function present(string $field): bool
    {
        return isset($_FILES[$field]) && (int) ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    /**
     * @param int  $maxWidth  daha genişse orantılı küçültülür
     * @param bool $allowIco  favicon için .ico kabul et
     * @param bool $webp      GD WebP destekliyorsa WebP'ye çevir (favicon için false)
     * @return array{0: ?string, 1: ?string} [dosya adı, hata]
     */
    public static function image(string $field, string $folder, int $maxWidth = 1600, bool $allowIco = false, bool $webp = true): array
    {
        $f   = $_FILES[$field] ?? null;
        $err = (int) ($f['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
            return [null, 'Dosya çok büyük (en fazla 5 MB; sunucunun upload_max_filesize ayarını da kontrol edin).'];
        }
        if ($err !== UPLOAD_ERR_OK || !is_uploaded_file((string) $f['tmp_name'])) {
            return [null, 'Dosya yüklenemedi (hata kodu ' . $err . ').'];
        }
        if ((int) $f['size'] > self::MAX_BYTES) {
            return [null, 'Dosya çok büyük (en fazla 5 MB).'];
        }

        $tmp  = (string) $f['tmp_name'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp) ?: '';

        $dir = self::dir($folder);
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            return [null, 'Yükleme klasörü oluşturulamadı: assets/uploads/' . $folder];
        }
        $name = bin2hex(random_bytes(8));

        if ($allowIco && in_array($mime, ['image/vnd.microsoft.icon', 'image/x-icon'], true)) {
            $target = "$name.ico";
            return move_uploaded_file($tmp, "$dir/$target") ? [$target, null] : [null, 'Dosya kaydedilemedi.'];
        }

        if (!isset(self::TYPES[$mime])) {
            return [null, 'Yalnızca JPG, PNG veya WebP görsel yükleyebilirsiniz' . ($allowIco ? ' (favicon için ICO da olur).' : '.')];
        }
        $info = @getimagesize($tmp);
        if (!$info || $info[0] < 1 || $info[1] < 1) {
            return [null, 'Dosya geçerli bir görsel değil.'];
        }
        if ($info[0] * $info[1] > 40_000_000) {
            return [null, 'Görselin çözünürlüğü çok yüksek.'];
        }

        // GD varsa yeniden kodla (temizler, küçültür); yoksa olduğu gibi kaydet
        if (self::gdSupports($mime)) {
            $target = self::reencode($tmp, $mime, $info[0], $info[1], $maxWidth, "$dir/$name", $webp);
            if ($target !== null) {
                return [$target, null];
            }
        }
        $target = $name . '.' . self::TYPES[$mime];
        return move_uploaded_file($tmp, "$dir/$target") ? [$target, null] : [null, 'Dosya kaydedilemedi.'];
    }

    /** Eski dosyayı sil (yalnızca kendi klasöründeki, kendi ürettiğimiz adlar) */
    public static function delete(string $folder, string $file): void
    {
        if ($file === '' || !preg_match('/^[a-f0-9]{16}\.(jpg|png|webp|ico)$/', $file)) {
            return;
        }
        $path = self::dir($folder) . '/' . $file;
        if (is_file($path)) {
            @unlink($path);
        }
    }

    private static function gdSupports(string $mime): bool
    {
        if (!function_exists('imagecreatetruecolor')) {
            return false;
        }
        return ($mime === 'image/jpeg' && function_exists('imagecreatefromjpeg'))
            || ($mime === 'image/png' && function_exists('imagecreatefrompng'))
            || ($mime === 'image/webp' && function_exists('imagecreatefromwebp'));
    }

    private static function reencode(string $tmp, string $mime, int $w, int $h, int $maxWidth, string $base, bool $webp): ?string
    {
        $src = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($tmp),
            'image/png'  => @imagecreatefrompng($tmp),
            'image/webp' => @imagecreatefromwebp($tmp),
            default      => false,
        };
        if (!$src) {
            return null;
        }
        $nw = $w;
        $nh = $h;
        if ($w > $maxWidth) {
            $nw = $maxWidth;
            $nh = (int) max(1, round($h * $maxWidth / $w));
        }
        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($src);

        // WebP destekleniyorsa WebP (küçük dosya), değilse asıl biçim
        if ($webp && function_exists('imagewebp')) {
            $ok = imagewebp($dst, "$base.webp", 82);
            $ext = 'webp';
        } elseif ($mime === 'image/png') {
            $ok = imagepng($dst, "$base.png", 6);
            $ext = 'png';
        } else {
            $ok = imagejpeg($dst, "$base.jpg", 85);
            $ext = 'jpg';
        }
        imagedestroy($dst);
        return $ok ? basename($base) . '.' . $ext : null;
    }
}
