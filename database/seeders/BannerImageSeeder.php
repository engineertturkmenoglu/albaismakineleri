<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BannerImageSeeder extends Seeder
{
    /** Banner sırasına göre renk çiftleri (koyu -> vurgu) */
    protected array $palette = [
        ['#0b1220', '#2563eb', '#0ea5e9'],
        ['#0b1a12', '#15803d', '#22c55e'],
        ['#1a0f06', '#c2410c', '#f97316'],
        ['#160b1f', '#7c3aed', '#a855f7'],
    ];

    public function run(): void
    {
        $disk = Storage::disk('public');

        Banner::orderBy('sort_order')->get()->each(function (Banner $banner, $i) use ($disk) {
            [$dark, $mid, $accent] = $this->palette[$i % count($this->palette)];
            $path = "seed/banner-{$banner->id}.svg";
            $disk->put($path, $this->svg($dark, $mid, $accent));
            $banner->update(['image' => $path]);
        });
    }

    protected function svg(string $dark, string $mid, string $accent): string
    {
        $gear = 'M11.078 2.25c-.917 0-1.699.663-1.85 1.567L9.05 4.889c-.02.12-.115.26-.297.348a7.493 7.493 0 0 0-.986.57c-.166.115-.334.126-.45.083L6.3 6.007a1.875 1.875 0 0 0-2.282.819l-.922 1.597a1.875 1.875 0 0 0 .432 2.385l.84.692c.095.078.17.229.154.43a7.598 7.598 0 0 0 0 1.139c.015.2-.059.352-.153.43l-.841.692a1.875 1.875 0 0 0-.432 2.385l.922 1.597a1.875 1.875 0 0 0 2.282.818l1.019-.382c.115-.043.283-.031.45.082.312.214.641.405.985.57.182.088.277.228.297.35l.178 1.071c.151.904.933 1.567 1.85 1.567h1.844c.916 0 1.699-.663 1.85-1.567l.178-1.072c.02-.12.114-.26.297-.349.344-.165.673-.356.985-.57.167-.114.335-.125.45-.082l1.02.382a1.875 1.875 0 0 0 2.28-.819l.923-1.597a1.875 1.875 0 0 0-.432-2.385l-.84-.692c-.095-.078-.17-.229-.154-.43a7.614 7.614 0 0 0 0-1.139c-.016-.2.059-.352.153-.43l.84-.692a1.875 1.875 0 0 0 .433-2.385l-.922-1.597a1.875 1.875 0 0 0-2.282-.818l-1.02.382c-.114.043-.282.031-.449-.083a7.49 7.49 0 0 0-.985-.57c-.183-.087-.277-.227-.297-.348l-.179-1.072a1.875 1.875 0 0 0-1.85-1.567h-1.843ZM12 15.75a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z';

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 600" width="1600" height="600">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$dark}"/>
      <stop offset="0.55" stop-color="{$mid}"/>
      <stop offset="1" stop-color="{$accent}"/>
    </linearGradient>
    <radialGradient id="glow" cx="0.5" cy="0.5" r="0.5">
      <stop offset="0" stop-color="{$accent}" stop-opacity="0.55"/>
      <stop offset="1" stop-color="{$accent}" stop-opacity="0"/>
    </radialGradient>
    <linearGradient id="fade" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0" stop-color="{$dark}" stop-opacity="0.9"/>
      <stop offset="0.6" stop-color="{$dark}" stop-opacity="0.2"/>
      <stop offset="1" stop-color="{$dark}" stop-opacity="0"/>
    </linearGradient>
  </defs>

  <rect width="1600" height="600" fill="url(#bg)"/>
  <circle cx="1250" cy="140" r="360" fill="url(#glow)"/>
  <circle cx="1500" cy="520" r="240" fill="url(#glow)" opacity="0.6"/>

  <g fill="#ffffff" opacity="0.10">
    <g transform="translate(1230 300) scale(13)"><path d="{$gear}" transform="translate(-12 -12)"/></g>
    <g transform="translate(1470 470) scale(6)"><path d="{$gear}" transform="translate(-12 -12)"/></g>
  </g>

  <g fill="none" stroke="#ffffff" stroke-opacity="0.10" stroke-width="2">
    <circle cx="1120" cy="500" r="150"/>
    <circle cx="1420" cy="120" r="90"/>
    <circle cx="980" cy="90" r="50"/>
  </g>

  <rect width="1600" height="600" fill="url(#fade)"/>
</svg>
SVG;
    }
}
