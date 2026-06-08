<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CardClick;
use App\Models\CardLead;
use App\Models\CardView;
use App\Models\DigitalCard;
use Illuminate\Http\Request;

class CardPublicController extends Controller
{
    public function show(Request $request, $slug)
    {
        $card = DigitalCard::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        CardView::create([
            'digital_card_id' => $card->id,
            'ip_address'      => $request->ip(),
            'user_agent'      => $request->userAgent(),
            'referer'         => $request->headers->get('referer'),
        ]);

        return view('frontend.cards.show', compact('card'));
    }

    public function downloadContact(Request $request, $slug)
    {
        $card = DigitalCard::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        CardClick::create([
            'digital_card_id' => $card->id,
            'type'            => 'save_contact',
            'ip_address'      => $request->ip(),
        ]);

        $vcard = "BEGIN:VCARD\n";
        $vcard .= "VERSION:3.0\n";
        $vcard .= "FN:" . $card->name . "\n";
        $vcard .= "ORG:" . ($card->company_name ?? '') . "\n";
        $vcard .= "TITLE:" . ($card->title ?? '') . "\n";
        $vcard .= "TEL;TYPE=CELL:" . ($card->phone ?? '') . "\n";
        $vcard .= "EMAIL:" . ($card->email ?? '') . "\n";
        $vcard .= "URL:" . ($card->company_url ?? '') . "\n";
        $vcard .= "ADR;TYPE=WORK:;;" . ($card->address ?? '') . "\n";
        $vcard .= "NOTE:" . ($card->headline ?? '') . "\n";
        $vcard .= "END:VCARD\n";

        $fileName = str_replace(' ', '-', strtolower($card->name)) . '.vcf';

        return response($vcard)
            ->header('Content-Type', 'text/vcard')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }

    public function storeLead(Request $request, $slug)
    {
        $card = DigitalCard::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        $request->validate([
            'name'    => 'nullable|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:50',
            'message' => 'nullable|string|max:1000',
        ]);

        CardLead::create([
            'digital_card_id' => $card->id,
            'name'            => $request->name,
            'email'           => $request->email,
            'phone'           => $request->phone,
            'message'         => $request->message,
            'ip_address'      => $request->ip(),
        ]);

        return back()->with('success', 'Your contact has been submitted successfully.');
    }

    public function trackClick(Request $request, $slug)
    {
        $card = DigitalCard::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        $request->validate([
            'type' => 'required|string|max:100',
        ]);

        CardClick::create([
            'digital_card_id' => $card->id,
            'type'            => $request->type,
            'ip_address'      => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
        ]);
    }
}