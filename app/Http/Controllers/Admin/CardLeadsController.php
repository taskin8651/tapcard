<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardLead;

class CardLeadsController extends Controller
{
    public function index()
    {
        $cardLeads = CardLead::with('digitalCard')
            ->latest()
            ->paginate(20);

        return view('admin.cardLeads.index', compact('cardLeads'));
    }

    public function show(CardLead $cardLead)
    {
        $cardLead->load('digitalCard');

        return view('admin.cardLeads.show', compact('cardLead'));
    }

    public function destroy(CardLead $cardLead)
    {
        $cardLead->delete();

        return redirect()
            ->route('admin.card-leads.index')
            ->with('success', 'Card lead deleted successfully.');
    }
}