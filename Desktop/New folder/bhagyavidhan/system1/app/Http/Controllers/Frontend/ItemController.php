<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use App\Models\Kundali;


class ItemController extends Controller
{
    /**
     * Display a paginated list of all active items (products and services).
     * Includes filtering capabilities.
     */
    public function index(Request $request)
    {
        // Base query to fetch items with their primary image and category
        $query = "
            SELECT i.*, c.name as category_name, 
                (SELECT image_url 
                    FROM item_images 
                    WHERE item_id = i.id  
                    LIMIT 1) as primary_image
            FROM items i
            JOIN categories c ON i.category_id = c.id
            WHERE i.is_active = 1
            AND i.item_type = 'SERVICE'
        ";


        $bindings = [];

        // Handle search query
        if ($request->has('search')) {
            $query .= " AND (i.name LIKE ? OR i.description LIKE ?)";
            $bindings[] = '%' . $request->search . '%';
            $bindings[] = '%' . $request->search . '%';
        }

        // Handle sorting
        $sortOrder = ' ORDER BY i.created_at DESC';
        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') $sortOrder = ' ORDER BY i.base_price ASC';
            if ($request->sort == 'price_desc') $sortOrder = ' ORDER BY i.base_price DESC';
            if ($request->sort == 'name_asc') $sortOrder = ' ORDER BY i.name ASC';
        }
        $query .= $sortOrder;

        $items = DB::select($query, $bindings);
        $categories = DB::select('SELECT * FROM categories ORDER BY name ASC');

        return view('frontend.items.index', compact('items', 'categories'));
    }



    public function Product(Request $request)
    {
        // Base query to fetch items with their primary image and category
       $query = "
            SELECT i.*, c.name as category_name, 
                (SELECT image_url 
                    FROM item_images 
                    WHERE item_id = i.id  
                    LIMIT 1) as primary_image
            FROM items i
            JOIN categories c ON i.category_id = c.id
            WHERE i.is_active = 1
            AND i.item_type = 'PRODUCT'
        ";


        $bindings = [];

        // Handle search query
        if ($request->has('search')) {
            $query .= " AND (i.name LIKE ? OR i.description LIKE ?)";
            $bindings[] = '%' . $request->search . '%';
            $bindings[] = '%' . $request->search . '%';
        }

        // Handle sorting
        $sortOrder = ' ORDER BY i.created_at DESC';
        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') $sortOrder = ' ORDER BY i.base_price ASC';
            if ($request->sort == 'price_desc') $sortOrder = ' ORDER BY i.base_price DESC';
            if ($request->sort == 'name_asc') $sortOrder = ' ORDER BY i.name ASC';
        }
        $query .= $sortOrder;

        $items = DB::select($query, $bindings);
        $categories = DB::select('SELECT * FROM categories ORDER BY name ASC');

        return view('frontend.items.index', compact('items', 'categories'));
    }

    /**
     * Display items belonging to a specific category.
     */
    public function indexByCategory($slug)
    {
        $category = DB::selectOne('SELECT * FROM categories WHERE slug = ?', [$slug]);

        if (!$category) {
            abort(404);
        }

       

        $items = DB::select('
            SELECT i.*, c.name as category_name, 
                   (SELECT image_url FROM item_images WHERE item_id = i.id  LIMIT 1) as primary_image
            FROM items i
            JOIN categories c ON i.category_id = c.id
            WHERE i.is_active = 1 AND i.category_id = ?
            ORDER BY i.created_at DESC
        ', [$category->id]);
        
        $categories = DB::select('SELECT * FROM categories ORDER BY name ASC');

        return view('frontend.items.index', compact('items', 'categories', 'category'));
    }

    /**
     * Display the detail page for a single item.
     */
    public function show($slug)
    {
        $item = DB::selectOne('SELECT * FROM items WHERE slug = ? AND is_active = 1', [$slug]);

        if (!$item) {
            abort(404);
        }

        // Fetch item images
        $item->images = DB::select('SELECT * FROM item_images WHERE item_id = ?', [$item->id]);

        // Fetch item attributes with attribute names
        $item->attributes = DB::select('
            SELECT ia.value, a.name 
            FROM item_attributes ia
            JOIN attributes a ON ia.attribute_id = a.id
            WHERE ia.item_id = ?
        ', [$item->id]);

        // Fetch reviews with user names
        $item->reviews = DB::select('
            SELECT r.*, u.name as user_name 
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            WHERE r.item_id = ?
            ORDER BY r.created_at DESC
        ', [$item->id]);

        return view('frontend.items.show', compact('item'));
    }

    public function storeReview(Request $request, $itemId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        // A simple check to prevent duplicate reviews, can be made more robust
        $existingReview = DB::selectOne('SELECT id FROM reviews WHERE item_id = ? AND user_id = ?', [$itemId, Auth::id()]);

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this item.');
        }

        DB::table('reviews')->insert([
            'item_id' => $itemId,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'created_at' => now(),
        ]);

        return back()->with('success', 'Thank you! Your review has been submitted.');
    }


    private function paginate(Collection $results, $perPage = 9)
    {
        $page = Paginator::resolveCurrentPage('page');
        $total = $results->count();
        return new LengthAwarePaginator($results->forPage($page, $perPage), $total, $perPage, $page, [
            'path' => Paginator::resolveCurrentPath(),
            'pageName' => 'page',
        ]);
    }

    

        public function zodiacshow($id)
        {
            $zodiac = DB::table('zodiacs')->where('id', $id)->first();

            if (!$zodiac) {
                abort(404);
            }

            return view('frontend.items.zodiac-show', compact('zodiac'));
        }


        public function Serviceshow($slug)
    {
        $item = DB::selectOne('SELECT * FROM items WHERE slug = ? AND is_active = 1', [$slug]);

        if (!$item) {
            abort(404);
        }

        // Fetch item images
        $item->images = DB::select('SELECT * FROM item_images WHERE item_id = ?', [$item->id]);

        // Fetch item attributes with attribute names
        $item->attributes = DB::select('
            SELECT ia.value, a.name 
            FROM item_attributes ia
            JOIN attributes a ON ia.attribute_id = a.id
            WHERE ia.item_id = ?
        ', [$item->id]);

        // Fetch reviews with user names
        $item->reviews = DB::select('
            SELECT r.*, u.name as user_name 
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            WHERE r.item_id = ?
            ORDER BY r.created_at DESC
        ', [$item->id]);

        return view('frontend.items.pandit', compact('item'));
    }




    public function Productshow($slug)
    {
        $item = DB::selectOne('SELECT * FROM items WHERE slug = ? AND is_active = 1', [$slug]);

        if (!$item) {
            abort(404);
        }

        // Fetch item images
        $item->images = DB::select('SELECT * FROM item_images WHERE item_id = ?', [$item->id]);

        // Fetch item attributes with attribute names
        $item->attributes = DB::select('
            SELECT ia.value, a.name 
            FROM item_attributes ia
            JOIN attributes a ON ia.attribute_id = a.id
            WHERE ia.item_id = ?
        ', [$item->id]);

        // Fetch reviews with user names
        $item->reviews = DB::select('
            SELECT r.*, u.name as user_name 
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            WHERE r.item_id = ?
            ORDER BY r.created_at DESC
        ', [$item->id]);

        return view('frontend.items.product', compact('item'));
    }


    public function create()
    {
        return view('frontend/kundali.create');
    }

    // Store the details and show the generated Kundali
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'birth_time' => 'required',
            'birth_place' => 'required|string|max:255',
        ]);

        $birthDateTime = Carbon::parse($request->birth_date . ' ' . $request->birth_time);

        // ** KUNDALI CALCULATION SIMULATION **
        // In a real application, this would involve a complex astrological library or API call.
        // Here, we simulate the output data structure.
        $simulatedData = $this->generateSimulatedKundaliData($birthDateTime);

        $kundali = Kundali::create([
            'user_id' => Auth::check() ? Auth::id() : null, // Save to user if logged in
            'name' => $request->name,
            'birth_datetime' => $birthDateTime,
            'birth_place' => $request->birth_place,
            'kundali_data' => $simulatedData,
        ]);

        return redirect()->route('kundali.show', $kundali->id);
    }

    // Display the saved Kundali report
    public function show11(Kundali $kundali)
    {
        // Optional: Ensure a user can only see their own Kundali if they are logged in
        if (Auth::check() && $kundali->user_id !== Auth::id()) {
            // This logic can be enhanced later. For now, we allow viewing.
        }
        return view('frontend/kundali.show', compact('kundali'));
    }

    /**
     * A helper function to generate fake but realistic-looking Kundali data.
     */
    private function generateSimulatedKundaliData(Carbon $birthDateTime)
    {
        $planets = ['Sun', 'Moon', 'Mars', 'Mercury', 'Jupiter', 'Venus', 'Saturn', 'Rahu', 'Ketu'];
        $rashis = ['Aries', 'Taurus', 'Gemini', 'Cancer', 'Leo', 'Virgo', 'Libra', 'Scorpio', 'Sagittarius', 'Capricorn', 'Aquarius', 'Pisces'];
        $nakshatras = ['Ashwini', 'Bharani', 'Krittika', 'Rohini', 'Mrigashira', 'Ardra', 'Punarvasu', 'Pushya', 'Ashlesha'];

        $planetaryPositions = [];
        foreach ($planets as $planet) {
            $planetaryPositions[$planet] = [
                'rashi' => $rashis[array_rand($rashis)],
                'house' => rand(1, 12),
                'degree' => rand(0, 29) . '.' . rand(10, 59),
            ];
        }

        return [
            'basic_details' => [
                'tithi' => 'Shukla Paksha, Saptami',
                'nakshatra' => $nakshatras[array_rand($nakshatras)],
                'yog' => 'Siddhi',
                'karan' => 'Bava',
                'gan' => 'Manushya',
                'varna' => 'Kshatriya',
            ],
            'planetary_positions' => $planetaryPositions,
            'charts' => [
                'lagna' => 'https://via.placeholder.com/300/0A1A2F/FFD700?text=Lagna+Chart',
                'navamsa' => 'https://via.placeholder.com/300/0A1A2F/FFD700?text=Navamsa+Chart',
            ],
            'predictions' => [
                'mangal_dosh' => (rand(0, 1) ? 'Yes, you are Manglik. Remedies are advised.' : 'No Mangal Dosh found.'),
                'personality' => 'You are a dynamic individual with a strong sense of leadership. Your ruling planet gives you a magnetic charm.',
                'career' => 'Fields related to technology, management, and creative arts are highly favorable for you.',
            ]
        ];
    }



}
