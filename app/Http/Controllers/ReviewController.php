<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store a new review
     */
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Check if user has purchased this product in the specified order
        $hasPurchased = auth()->user()
            ->orders()
            ->where('id', $request->order_id)
            ->where('status', 'delivered')
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();

        if (!$hasPurchased) {
            return back()->with('error', 'Anda hanya bisa memberi review untuk produk yang sudah Anda beli dan terima.');
        }

        // Check if review already exists
        $existingReview = Review::where('user_id', auth()->id())
                               ->where('product_id', $product->id)
                               ->where('order_id', $request->order_id)
                               ->exists();

        if ($existingReview) {
            return back()->with('error', 'Anda sudah memberikan review untuk produk ini.');
        }

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'order_id' => $request->order_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih atas review Anda!');
    }

    /**
     * Get reviews for a product
     */
    public function index(Product $product)
    {
        $reviews = $product->approvedReviews()
                          ->with('user')
                          ->latest()
                          ->paginate(10);

        return view('reviews.index', compact('product', 'reviews'));
    }
}
