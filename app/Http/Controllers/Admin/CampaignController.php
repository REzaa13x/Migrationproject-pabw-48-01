<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Campaign;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::orderBy('created_at', 'DESC')->get();
        return view('Admin.Campaigns.daftar-kampanye', compact('campaigns'));
    }

    public function create()
    {
        return view('Admin.Campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'target_amount' => 'required|numeric|min:1000',
            'end_date' => 'nullable|date',
        ]);

        Campaign::create([
            'id' => (string) Str::uuid(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'target_amount' => $validated['target_amount'],
            'end_date' => $validated['end_date'] ?? null,
        ]);

        return redirect()->route('admin.campaigns.index')
                         ->with('success', 'Kampanye berhasil dibuat.');
    }

    public function edit($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('Admin.Campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'target_amount' => 'required|numeric|min:1000',
            'end_date' => 'nullable|date',
        ]);

        $campaign->update($validated);

        return redirect()->route('admin.campaigns.index')
                         ->with('success', 'Kampanye berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->delete();

        return redirect()->route('admin.campaigns.index')
                         ->with('success', 'Kampanye berhasil dihapus.');
    }
}
