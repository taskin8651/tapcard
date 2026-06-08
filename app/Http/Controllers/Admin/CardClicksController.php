<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardClick;

class CardClicksController extends Controller
{
    public function index()
    {
        $cardClicks = CardClick::with('digitalCard')
            ->latest()
            ->paginate(30);

        return view('admin.cardClicks.index', compact('cardClicks'));
    }

    public function show(CardClick $cardClick)
    {
        $cardClick->load('digitalCard');

        return view('admin.cardClicks.show', compact('cardClick'));
    }

    public function destroy(CardClick $cardClick)
    {
        $cardClick->delete();

        return redirect()
            ->route('admin.card-clicks.index')
            ->with('success', 'Card click deleted successfully.');
    }
}