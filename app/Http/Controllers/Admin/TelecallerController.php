<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Telecaller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TelecallerController extends Controller
{
    /**
     * Display all telecallers.
     */
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $totalTelecallers = Telecaller::count();

        $activeTelecallers = Telecaller::where('is_active', true)->count();

        $inactiveTelecallers = Telecaller::where('is_active', false)->count();

        $telecallers = Telecaller::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.telecallers.index', compact(
            'telecallers',
            'totalTelecallers',
            'activeTelecallers',
            'inactiveTelecallers',
            'search'
        ));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.telecallers.create');
    }

    /**
     * Store a new telecaller.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:telecallers,email'],
            'mobile'    => ['required', 'string', 'max:20', 'unique:telecallers,mobile'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['required', 'boolean'],
        ]);

        Telecaller::create($validated);

        return redirect()
            ->route('admin.telecallers.index')
            ->with('success', 'Telecaller created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Telecaller $telecaller)
    {
        return view('admin.telecallers.edit', compact('telecaller'));
    }

    /**
     * Update telecaller.
     */
    public function update(Request $request, Telecaller $telecaller)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],

            'email'     => [
                'required',
                'email',
                'max:255',
                Rule::unique('telecallers', 'email')->ignore($telecaller->id),
            ],

            'mobile'    => [
                'required',
                'string',
                'max:20',
                Rule::unique('telecallers', 'mobile')->ignore($telecaller->id),
            ],

            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],

            'is_active' => ['required', 'boolean'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $telecaller->update($validated);

        return redirect()
            ->route('admin.telecallers.index')
            ->with('success', 'Telecaller updated successfully.');
    }

    /**
     * Activate or deactivate telecaller.
     */
    public function toggleStatus(Telecaller $telecaller)
    {
        $telecaller->update([
            'is_active' => ! $telecaller->is_active,
        ]);

        return back()->with(
            'success',
            $telecaller->is_active
                ? 'Telecaller activated successfully.'
                : 'Telecaller deactivated successfully.'
        );
    }
}
