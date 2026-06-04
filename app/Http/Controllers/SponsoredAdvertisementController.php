<?php

namespace App\Http\Controllers;

use App\Models\SponsoredAdvertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SponsoredAdvertisementController extends Controller
{
    public function index()
    {
        $sponsors = SponsoredAdvertisement::orderBy('display_order')
            ->orderByDesc('id')
            ->paginate(10);

        return view('pages.sponsor.index', compact('sponsors'));
    }

    public function create()
    {
        return view('pages.sponsor.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'subtitle'       => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'target_url'     => 'nullable|url|max:500',
            'badge_text'     => 'nullable|string|max:100',
            'cta_text'       => 'nullable|string|max:100',
            'gradient_from'  => 'required|string|max:20',
            'gradient_to'    => 'required|string|max:20',
            'display_order'  => 'nullable|integer|min:0',
            'status'         => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('sponsors', 'public');
        }

        SponsoredAdvertisement::create($validated);

        return redirect()
            ->route('sponsor.index')
            ->with('success', 'Sponsored advertisement created successfully!');
    }

    public function edit($id)
    {
        $sponsor = SponsoredAdvertisement::findOrFail($id);

        return view('pages.sponsor.edit', compact('sponsor'));
    }

    public function update(Request $request, $id)
    {
        $sponsor = SponsoredAdvertisement::findOrFail($id);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'subtitle'       => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'target_url'     => 'nullable|url|max:500',
            'badge_text'     => 'nullable|string|max:100',
            'cta_text'       => 'nullable|string|max:100',
            'gradient_from'  => 'required|string|max:20',
            'gradient_to'    => 'required|string|max:20',
            'display_order'  => 'nullable|integer|min:0',
            'status'         => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($sponsor->image) {
                Storage::disk('public')->delete($sponsor->image);
            }

            $validated['image'] = $request->file('image')->store('sponsors', 'public');
        }

        $sponsor->update($validated);

        return redirect()
            ->route('sponsor.index')
            ->with('success', 'Sponsored advertisement updated successfully!');
    }

    public function destroy($id)
    {
        $sponsor = SponsoredAdvertisement::findOrFail($id);

        if ($sponsor->image) {
            Storage::disk('public')->delete($sponsor->image);
        }

        $sponsor->delete();

        return redirect()
            ->route('sponsor.index')
            ->with('success', 'Sponsored advertisement deleted successfully!');
    }
}