<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardView;

class CardViewsController extends Controller
{
    public function index()
    {
        $cardViews = CardView::with('digitalCard')
            ->latest()
            ->paginate(30);

        return view('admin.cardViews.index', compact('cardViews'));
    }

    public function show(CardView $cardView)
    {
        $cardView->load('digitalCard');

        return view('admin.cardViews.show', compact('cardView'));
    }

    public function destroy(CardView $cardView)
    {
        $cardView->delete();

        return redirect()
            ->route('admin.card-views.index')
            ->with('success', 'Card view deleted successfully.');
    }
}