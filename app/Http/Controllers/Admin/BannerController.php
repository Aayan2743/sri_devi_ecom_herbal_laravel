<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Throwable;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $query = Banner::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $banners = $query
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request, ImageService $imageService)
    {
        $validated = $request->validate([
            'title'         => ['nullable', 'string', 'max:255'],
            'subtitle'      => ['nullable', 'string', 'max:255'],

            'desktop_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'mobile_image'  => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'alt_text'      => ['nullable', 'string', 'max:255'],
            'button_text'   => ['nullable', 'string', 'max:100'],
            'button_url'    => ['nullable', 'string', 'max:2048'],
            'target'        => ['required', Rule::in(['_self', '_blank'])],
            'sort_order'    => ['required', 'integer', 'min:0'],
            'is_active'     => ['nullable', 'boolean'],
        ]);

        $storedPaths = [];

        try {
            $desktopPath = $imageService->store(
                $request->file('desktop_image'),
                'banners',
                'public',
                85
            );

            $storedPaths[] = $desktopPath;

            $mobilePath = null;

            if ($request->hasFile('mobile_image')) {
                $mobilePath = $imageService->store(
                    $request->file('mobile_image'),
                    'banners',
                    'public',
                    85
                );

                $storedPaths[] = $mobilePath;
            }

            Banner::create([
                'title'         => $validated['title'] ?? null,
                'subtitle'      => $validated['subtitle'] ?? null,
                'desktop_image' => $desktopPath,
                'mobile_image'  => $mobilePath,
                'alt_text'      => $validated['alt_text'] ?? null,
                'button_text'   => $validated['button_text'] ?? null,
                'button_url'    => $validated['button_url'] ?? null,
                'target'        => $validated['target'],
                'sort_order'    => $validated['sort_order'],
                'is_active'     => $request->boolean('is_active'),
            ]);

            Cache::forget('home_banners');

            return redirect()
                ->route('admin.banners.index')
                ->with('success', 'Banner created successfully.');

        } catch (Throwable $e) {
            foreach ($storedPaths as $path) {
                $imageService->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Unable to create banner. Please try again.');
        }
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(
        Request $request,
        Banner $banner,
        ImageService $imageService
    ) {
        $validated = $request->validate([
            'title'         => ['nullable', 'string', 'max:255'],
            'subtitle'      => ['nullable', 'string', 'max:255'],

            'desktop_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'mobile_image'  => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'alt_text'      => ['nullable', 'string', 'max:255'],
            'button_text'   => ['nullable', 'string', 'max:100'],
            'button_url'    => ['nullable', 'string', 'max:2048'],
            'target'        => ['required', Rule::in(['_self', '_blank'])],
            'sort_order'    => ['required', 'integer', 'min:0'],
            'is_active'     => ['nullable', 'boolean'],
        ]);

        $newPaths = [];

        try {
            $data = [
                'title'       => $validated['title'] ?? null,
                'subtitle'    => $validated['subtitle'] ?? null,
                'alt_text'    => $validated['alt_text'] ?? null,
                'button_text' => $validated['button_text'] ?? null,
                'button_url'  => $validated['button_url'] ?? null,
                'target'      => $validated['target'],
                'sort_order'  => $validated['sort_order'],
                'is_active'   => $request->boolean('is_active'),
            ];

            if ($request->hasFile('desktop_image')) {
                $path = $imageService->store(
                    $request->file('desktop_image'),
                    'banners',
                    'public',
                    85
                );

                $newPaths[]            = $path;
                $data['desktop_image'] = $path;
            }

            if ($request->hasFile('mobile_image')) {
                $path = $imageService->store(
                    $request->file('mobile_image'),
                    'banners',
                    'public',
                    85
                );

                $newPaths[]           = $path;
                $data['mobile_image'] = $path;
            }

            $oldDesktop = $banner->desktop_image;
            $oldMobile  = $banner->mobile_image;

            $banner->update($data);

            if (isset($data['desktop_image'])) {
                $imageService->delete($oldDesktop);
            }

            if (isset($data['mobile_image'])) {
                $imageService->delete($oldMobile);
            }

            return redirect()
                ->route('admin.banners.index')
                ->with('success', 'Banner updated successfully.');

        } catch (Throwable $e) {
            foreach ($newPaths as $path) {
                $imageService->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Unable to update banner. Please try again.');
        }
    }

    public function toggleStatus(Banner $banner)
    {
        $banner->update([
            'is_active' => ! $banner->is_active,
        ]);
        Cache::forget('home_banners');

        return back()->with('success', 'Banner status updated.');
    }

    public function destroy(Banner $banner, ImageService $imageService)
    {
        $desktopPath = $banner->desktop_image;
        $mobilePath  = $banner->mobile_image;

        $banner->delete();

        $imageService->delete($desktopPath);
        $imageService->delete($mobilePath);

        Cache::forget('home_banners');

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner deleted successfully.');
    }
}
