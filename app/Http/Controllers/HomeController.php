<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page with dynamic products from the database.
     */
    public function index(Request $request): View
    {
        $query = Product::query();

        // Optional category filter
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Optional search filter
        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm)
                  ->orWhere('description', 'like', $searchTerm)
                  ->orWhere('category', 'like', $searchTerm);
            });
        }

        // Optional featured filter
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        // Execute Eloquent query to obtain the collection of products
        $products = $query->latest()->get();

        // Distinct categories directly from database for filter pills
        $categories = Product::select('category')->distinct()->pluck('category');

        // Featured products collection for special highlights
        $featuredProducts = Product::where('is_featured', true)->take(4)->get();

        return view('pages.home', [
            'products' => $products,
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'selectedCategory' => $request->get('category', 'all'),
            'searchQuery' => $request->get('search', ''),
        ]);
    }
}
