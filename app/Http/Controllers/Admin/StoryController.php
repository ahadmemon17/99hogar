<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\General;
use App\Http\Controllers\Controller;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class StoryController extends Controller
{
    public function index()
    {
        $stories = Story::orderByDesc('created_at')->paginate(15);

        return view('admin/stories/index', compact('stories'));
    }

    public function create()
    {
        $story = new Story();

        return view('admin/stories/form', compact('story'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));
        $story = new Story();
        $this->saveStory($request, $story, $data);

        return redirect()->route('admin/stories')->with('success', 'Story created successfully.');
    }

    public function edit(Story $story)
    {
        return view('admin/stories/form', compact('story'));
    }

    public function update(Request $request, Story $story)
    {
        $data = $request->validate($this->rules(false));
        $oldImage = $story->image;
        $this->saveStory($request, $story, $data);

        if ($request->hasFile('image')) {
            (new General())->deleteFile($oldImage, 'stories');
        }

        return redirect()->route('admin/stories')->with('success', 'Story updated successfully.');
    }

    public function destroy(Story $story)
    {
        $image = $story->image;
        $story->delete();
        (new General())->deleteFile($image, 'stories');

        return redirect()->route('admin/stories')->with('success', 'Story deleted successfully.');
    }

    private function rules(bool $requireImage): array
    {
        return [
            'category' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'image' => [$requireImage ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'link' => [
                'nullable',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === null || trim($value) === '') {
                        return;
                    }

                    $link = trim($value);
                    $scheme = parse_url($link, PHP_URL_SCHEME);
                    $isRelativePath = str_starts_with($link, '/') && !str_starts_with($link, '//');
                    $isHttpUrl = in_array(strtolower((string) $scheme), ['http', 'https'], true)
                        && filter_var($link, FILTER_VALIDATE_URL);

                    if (!$isRelativePath && !$isHttpUrl) {
                        $fail('Enter a site path beginning with / or a full http/https URL.');
                    }
                },
            ],
            'is_active' => 'nullable|boolean',
        ];
    }

    private function saveStory(Request $request, Story $story, array $data): void
    {
        $story->category = $data['category'];
        $story->title = $data['title'];
        $story->description = $data['description'] ?? null;
        $story->link = trim($data['link'] ?? '') ?: null;
        $story->is_active = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $result = (new General())->uploadFile($request->file('image'), 'stories');
            if (!$result['status']) {
                throw ValidationException::withMessages(['image' => $result['message']]);
            }
            $story->image = $result['file_name'];
        }

        $story->save();
    }
}
