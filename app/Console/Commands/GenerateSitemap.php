<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Blog;

class GenerateSitemap extends Command
{
    /**
     * Nama perintah Artisan yang dipanggil di terminal atau scheduler.
     */
    protected $signature = 'sitemap:generate';

    /**
     * Keterangan perintah saat dicek lewat `php artisan list`.
     */
    protected $description = 'Generate file sitemap.xml untuk website UMKM Web Kita';

    public function handle()
    {
        $sitemap = Sitemap::create()
            // 1. Halaman Utama (Home)
            ->add(Url::create('/')
                ->setPriority(1.0)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))

            // 2. Halaman Daftar Portfolio & Artikel
            ->add(Url::create('/portfolio')
                ->setPriority(0.9)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create('/artikel')
                ->setPriority(0.9)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))

            // 3. Halaman Statis Layanan, Harga, dan Profil
            ->add(Url::create('/layanan')
                ->setPriority(0.8)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
            ->add(Url::create('/harga')
                ->setPriority(0.8)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
            ->add(Url::create('/tentang-kami')
                ->setPriority(0.7)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY));

        // 4. Halaman Dinamis Detail Blog (/blog/{slug})
        Blog::where('status', 'published')
            ->latest()
            ->get()
            ->each(function (Blog $blog) use ($sitemap) {
                $sitemap->add(
                    Url::create("/blog/{$blog->slug}")
                        ->setLastModificationDate($blog->updated_at)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                        ->setPriority(0.8)
                );
            });

        // Simpan file hasil ke public/sitemap.xml
        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap berhasil dibuat di public/sitemap.xml!');
    }
}
