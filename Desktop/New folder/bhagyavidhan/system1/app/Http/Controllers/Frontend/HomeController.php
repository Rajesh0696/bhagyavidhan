<?php
// app/Http/Controllers/Frontend/HomeController.php (UPDATED)

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Display the homepage with dynamic sections.
     */
    public function index()
    {
        $pageSectionsRaw = DB::select('SELECT * FROM page_sections WHERE page_slug = "homepage" AND is_active = 1 ORDER BY sort_order ASC');
        
        $pageSections = [];
        foreach ($pageSectionsRaw as $section) {
            $section->content = json_decode($section->content, true);
            $pageSections[$section->section_slug] = $section;
        }

        $featuredServices = DB::select("
            SELECT i.id, i.name, i.slug, i.base_price, i.item_type, 
                   (SELECT image_url FROM item_images WHERE item_id = i.id  LIMIT 1) as primary_image,
                   (SELECT AVG(rating) FROM reviews WHERE item_id = i.id) as avg_rating
            FROM items i
            WHERE i.is_featured = 1 AND i.is_active = 1 AND i.item_type = 'SERVICE'
            LIMIT 4
        ");

        $TalkServices = DB::select("
                SELECT i.id, i.name, i.slug, i.base_price, i.item_type,i.size,  
                    (SELECT image_url FROM item_images WHERE item_id = i.id  LIMIT 1) as primary_image,
                    (SELECT AVG(rating) FROM reviews WHERE item_id = i.id) as avg_rating
                FROM items i
                WHERE i.is_featured = 1 
                AND i.is_active = 1 
                AND i.item_type = 'SERVICE'
                AND i.category_id = 15
                LIMIT 4
            ");

         $PoojaServices = DB::select("
                SELECT i.id, i.name, i.slug, i.base_price, i.item_type, 
                    (SELECT image_url FROM item_images WHERE item_id = i.id  LIMIT 1) as primary_image,
                    (SELECT AVG(rating) FROM reviews WHERE item_id = i.id) as avg_rating
                FROM items i
                WHERE i.is_featured = 1 
                AND i.is_active = 1 
                AND i.item_type = 'SERVICE'
                AND i.category_id = 14
            ");

        

        $featuredProducts = DB::select("
            SELECT i.id, i.name, i.slug, i.base_price, i.item_type, 
                   (SELECT image_url FROM item_images WHERE item_id = i.id  LIMIT 1) as primary_image,
                   (SELECT AVG(rating) FROM reviews WHERE item_id = i.id) as avg_rating
            FROM items i
            WHERE i.is_featured = 1 AND i.is_active = 1 AND i.item_type = 'PRODUCT'
            LIMIT 8
        ");

        $testimonials = DB::table('testimonials')
        ->where('is_active', 1)
        ->orderBy('created_at', 'desc')
        ->get();

        $blogs = DB::table('blogs')
        ->where('is_published', 1) 
        ->orderBy('id', 'desc') 
        ->limit(5) 
        ->get();

        $faqs = DB::select('SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 5');

        $data=DB::table('zodiacs')->get();
    

        return view('frontend.home', compact('pageSections', 'featuredServices', 'featuredProducts', 'faqs', 'testimonials', 'blogs','PoojaServices','data','TalkServices'));
    }

    public function subscribeNewsletter(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        // Here you would add the logic to save the email to a database table or a third-party service.
        // For now, we'll just redirect back with a success message.
        return back()->with('success', 'Thank you for subscribing to our newsletter!');
    }



    public function TempleBook()
    {

        $TempleServices = DB::select("
                SELECT i.id, i.name, i.slug, i.base_price, i.item_type, 
                    (SELECT image_url FROM item_images WHERE item_id = i.id  LIMIT 1) as primary_image,
                    (SELECT AVG(rating) FROM reviews WHERE item_id = i.id) as avg_rating
                FROM items i
                WHERE i.is_featured = 1 
                AND i.is_active = 1 
                AND i.item_type = 'SERVICE'
                AND i.category_id = 13
            ");

            //dd($TempleServices);

          // Debugging line to check TempleServices data
        return view('frontend.temple.temple-list',compact('TempleServices'));
    }

        public function EliteRoom()
    {

        $Elite = DB::table('items')->where('id','34')->first();

            //dd($TempleServices);

          // Debugging line to check TempleServices data
        return view('frontend.partials.elite',compact('Elite'));
    }
    
}