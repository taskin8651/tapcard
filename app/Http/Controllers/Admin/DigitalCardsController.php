<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DigitalCard;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DigitalCardsController extends Controller
{
    public function index()
    {
        $digitalCards = DigitalCard::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.digitalCards.index', compact('digitalCards'));
    }

    public function create()
    {
        $users = User::pluck('name', 'id')->prepend('Select User', '');

        return view('admin.digitalCards.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'         => 'nullable|exists:users,id',
            'name'            => 'required|string|max:255',
            'title'           => 'nullable|string|max:255',
            'department'      => 'nullable|string|max:255',
            'company_name'    => 'nullable|string|max:255',
            'accreditations'  => 'nullable|string|max:255',
            'headline'        => 'nullable|string|max:255',
            'email'           => 'nullable|email|max:255',
            'phone'           => 'nullable|string|max:50',
            'company_url'     => 'nullable|string|max:255',
            'custom_link'     => 'nullable|string|max:255',
            'address'         => 'nullable|string',
            'x_link'          => 'nullable|string|max:255',
            'instagram'       => 'nullable|string|max:255',
            'threads'         => 'nullable|string|max:255',
            'linkedin'        => 'nullable|string|max:255',
            'facebook'        => 'nullable|string|max:255',
            'youtube'         => 'nullable|string|max:255',
            'brand_color'     => 'nullable|string|max:20',
            'company_logo'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5000',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5000',
            'cover_photo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5000',
        ]);

        $data = $request->except(['company_logo', 'profile_picture', 'cover_photo']);

        $data['slug'] = $this->generateUniqueSlug($request->name);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['brand_color'] = $request->brand_color ?? '#3da5ff';

        if ($request->hasFile('company_logo')) {
            $data['company_logo'] = $request->file('company_logo')->store('cards', 'public');
        }

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('cards', 'public');
        }

        if ($request->hasFile('cover_photo')) {
            $data['cover_photo'] = $request->file('cover_photo')->store('cards', 'public');
        }

        DigitalCard::create($data);

        return redirect()
            ->route('admin.digital-cards.index')
            ->with('success', 'Digital card created successfully.');
    }

    public function show(DigitalCard $digitalCard)
    {
        $digitalCard->load(['user', 'leads', 'views', 'clicks']);

        return view('admin.digitalCards.show', compact('digitalCard'));
    }

    public function edit(DigitalCard $digitalCard)
    {
        $users = User::pluck('name', 'id')->prepend('Select User', '');

        return view('admin.digitalCards.edit', compact('digitalCard', 'users'));
    }

    public function update(Request $request, DigitalCard $digitalCard)
    {
        $request->validate([
            'user_id'         => 'nullable|exists:users,id',
            'name'            => 'required|string|max:255',
            'title'           => 'nullable|string|max:255',
            'department'      => 'nullable|string|max:255',
            'company_name'    => 'nullable|string|max:255',
            'accreditations'  => 'nullable|string|max:255',
            'headline'        => 'nullable|string|max:255',
            'email'           => 'nullable|email|max:255',
            'phone'           => 'nullable|string|max:50',
            'company_url'     => 'nullable|string|max:255',
            'custom_link'     => 'nullable|string|max:255',
            'address'         => 'nullable|string',
            'x_link'          => 'nullable|string|max:255',
            'instagram'       => 'nullable|string|max:255',
            'threads'         => 'nullable|string|max:255',
            'linkedin'        => 'nullable|string|max:255',
            'facebook'        => 'nullable|string|max:255',
            'youtube'         => 'nullable|string|max:255',
            'brand_color'     => 'nullable|string|max:20',
            'company_logo'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5000',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5000',
            'cover_photo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5000',
        ]);

        $data = $request->except(['company_logo', 'profile_picture', 'cover_photo']);

        if ($digitalCard->name !== $request->name) {
            $data['slug'] = $this->generateUniqueSlug($request->name, $digitalCard->id);
        }

        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['brand_color'] = $request->brand_color ?? '#3da5ff';

        if ($request->hasFile('company_logo')) {
            $this->deleteImage($digitalCard->company_logo);
            $data['company_logo'] = $request->file('company_logo')->store('cards', 'public');
        }

        if ($request->hasFile('profile_picture')) {
            $this->deleteImage($digitalCard->profile_picture);
            $data['profile_picture'] = $request->file('profile_picture')->store('cards', 'public');
        }

        if ($request->hasFile('cover_photo')) {
            $this->deleteImage($digitalCard->cover_photo);
            $data['cover_photo'] = $request->file('cover_photo')->store('cards', 'public');
        }

        $digitalCard->update($data);

        return redirect()
            ->route('admin.digital-cards.index')
            ->with('success', 'Digital card updated successfully.');
    }

    public function destroy(DigitalCard $digitalCard)
    {
        $this->deleteImage($digitalCard->company_logo);
        $this->deleteImage($digitalCard->profile_picture);
        $this->deleteImage($digitalCard->cover_photo);

        $digitalCard->delete();

        return redirect()
            ->route('admin.digital-cards.index')
            ->with('success', 'Digital card deleted successfully.');
    }

    private function generateUniqueSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        while (
            DigitalCard::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    private function deleteImage($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}