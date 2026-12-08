<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Support\ImageStore;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BannerController extends Controller
{
    /** Public: only banners that are active and inside their date range. */
    public function publicIndex()
    {
        $banners = Banner::live()->get()->map(fn (Banner $b) => [
            'id' => $b->id,
            'title' => $b->title,
            'image_url' => $b->image_src,
            'link_url' => $b->safe_link,
            'rotation_time' => $b->rotation_time ?: 5,
        ]);

        return response()->json(['success' => true, 'data' => $banners]);
    }

    /** Admin: every banner, whatever its state. */
    public function index()
    {
        return response()->json(['success' => true, 'data' => Banner::orderBy('display_order')->orderBy('id')->get()]);
    }

    private function rules(bool $creating): array
    {
        return [
            'title' => 'required|string|max:255',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_url' => [($creating ? 'required_without:image_file' : 'nullable'), 'nullable', 'string', 'max:2048', 'regex:#^(https?://|/?media/\d+$|/?assets/)#i'],
            'link_url' => ['nullable', 'string', 'max:2048', 'regex:#^(https?://|/(?!/))#i'],
            'display_order' => 'nullable|integer|min:0|max:10000',
            'rotation_time' => 'nullable|integer|min:2|max:60',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'sometimes|boolean',
        ];
    }

    private function when(?string $value): ?Carbon
    {
        return $value ? Carbon::parse($value)->setTimezone(config('app.timezone')) : null;
    }

    private function attributes(Request $request, array $data, ?Banner $existing = null): array
    {
        $image = $existing?->image_url;
        if ($request->hasFile('image_file')) {
            $image = ImageStore::put($request->file('image_file'), 1920);
        } elseif (!empty($data['image_url'])) {
            $image = $data['image_url'];
        }

        return [
            'title' => $data['title'],
            'image_url' => $image,
            'link_url' => $data['link_url'] ?? null,
            'display_order' => $data['display_order'] ?? 0,
            'rotation_time' => $data['rotation_time'] ?? 5,
            'start_date' => $this->when($data['start_date'] ?? null),
            'end_date' => $this->when($data['end_date'] ?? null),
            'is_active' => $data['is_active'] ?? true,
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));
        $banner = Banner::create($this->attributes($request, $data));

        return response()->json(['success' => true, 'id' => $banner->id, 'data' => $banner], 201);
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);
        $data = $request->validate($this->rules(false));
        $oldImage = $banner->image_url;

        $banner->update($this->attributes($request, $data, $banner));
        if ($oldImage !== $banner->image_url) {
            $this->forgetImage($oldImage);
        }

        return response()->json(['success' => true, 'data' => $banner]);
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->delete();
        $this->forgetImage($banner->image_url);

        return response()->json(['success' => true]);
    }

    public function toggle($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->update(['is_active' => !$banner->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Banner status updated',
            'is_active' => $banner->is_active,
        ]);
    }

    /** Stand-alone image upload (kept for API users); the image is stored in the database. */
    public function upload(Request $request)
    {
        $request->validate(['image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120']);
        $path = ImageStore::put($request->file('image'), 1920);

        return response()->json(['success' => true, 'filename' => $path, 'path' => $path]);
    }

    public function delete(Request $request)
    {
        $path = (string) $request->input('filename');

        return $this->forgetImage($path)
            ? response()->json(['success' => true])
            : response()->json(['success' => false], 404);
    }

    /** Remove a database-stored image once nothing references it any more. */
    private function forgetImage(?string $path): bool
    {
        if (!$path || !preg_match('#^/?media/(\d+)$#', $path, $m)) {
            return false;
        }

        $id = (int) $m[1];
        $inUse = DB::table('banners')->whereIn('image_url', ["media/$id", "/media/$id"])->exists()
            || DB::table('products')->whereIn('image', ["media/$id", "/media/$id"])->exists();

        return !$inUse && DB::table('media')->where('id', $id)->delete() > 0;
    }
}
