<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Brand;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomepageClientController extends Controller
{
    private function getSection(string $name, string $defaultTitle): Setting
    {
        $setting = Setting::firstWhere('section_name', $name);
        if (!$setting) {
            $setting = new Setting();
            $setting->section_name = $name;
            $setting->title = $defaultTitle;
            $setting->description = '';
            $setting->show_items = 10;
            $setting->is_show = true;
        }
        return $setting;
    }

    function index(): View
    {
        // SETTINGS
        $hero = $this->getSection('hero', 'Hero');
        $promo = $this->getSection('promo', 'Promo');
        $auction = $this->getSection('auction', 'Lelang');
        $product = $this->getSection('product', 'Produk');
        $testimonial = $this->getSection('testimonial', 'Testimonial');
        $faq = $this->getSection('faq', 'FAQ');
        $brand = $this->getSection('brand', 'Brand');
        $link = $this->getSection('link', 'Link');

        return view('admin.homepage-client.index', compact(
            'hero',
            'promo',
            'auction',
            'product',
            'testimonial',
            'faq',
            'brand',
            'link',
        ));
    }

    function update(Request $request, $section_name)
    {
        $request->validate([
            'title' => ['required'],
            'show_items' => ['numeric', 'min:1', 'max:100']
        ], [
            'title.required' => 'Judul tidak boleh kosong!'
        ], []);

        $data = Setting::firstOrCreate(['section_name' => $section_name], [
            'title' => $request->title,
            'description' => $request->description,
            'show_items' => $request->show_items ?? 10,
            'is_show' => $request->is_show ?? true,
        ]);
        $data->update($request->all());

        $section_name = $section_name === 'auction' ? 'lelang' : $section_name;
        return redirect()->back()->with('success', 'Data ' . $section_name . ' berhasil diupdate!');
    }
}
