<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MaterialController extends Controller
{
    private function resolveClassScope(Request $request): array
    {
        $scope = $request->input('class_scope', 'all');

        if ($scope === 'all') {
            return [
                'class_id' => null,
                'target_grade' => null,
            ];
        }

        if (in_array($scope, ['grade:VII', 'grade:VIII', 'grade:IX'], true)) {
            return [
                'class_id' => null,
                'target_grade' => substr($scope, 6),
            ];
        }

        if (str_starts_with($scope, 'class:')) {
            $classId = (int) substr($scope, 6);

            $exists = Auth::user()
                ->teachingClasses()
                ->whereKey($classId)
                ->exists();

            if (!$exists) {
                throw ValidationException::withMessages([
                    'class_scope' => 'Kelas tidak valid atau bukan kelas yang Anda ampu.',
                ]);
            }

            return [
                'class_id' => $classId,
                'target_grade' => null,
            ];
        }

        throw ValidationException::withMessages([
            'class_scope' => 'Pilihan kelas tidak valid.',
        ]);
    }

    private function validateYoutube(?string $url): void
    {
        if (!$url) {
            return;
        }

        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');

        if (!in_array($host, [
            'youtube.com',
            'www.youtube.com',
            'm.youtube.com',
            'youtu.be',
            'www.youtu.be',
        ], true)) {
            throw ValidationException::withMessages([
                'youtube_url' => 'Tautan harus berasal dari YouTube.',
            ]);
        }
    }

    private function validateMaterial(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'subject' => ['required', 'string', 'max:255'],
            'topic' => ['nullable', 'string', 'max:255'],
            'class_scope' => ['required', 'string'],
            'youtube_url' => ['nullable', 'url', 'max:2048'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published' => ['nullable', 'boolean'],
            'files.*' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:10240'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateMaterial($request);

        $this->validateYoutube($validated['youtube_url'] ?? null);

        $scope = $this->resolveClassScope($request);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('materials/images', 'public');
        }

        $material = Material::create(array_merge($scope, [
            'teacher_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'content' => $validated['content'] ?? null,
            'subject' => $validated['subject'],
            'topic' => $validated['topic'] ?? null,
            'youtube_url' => $validated['youtube_url'] ?? null,
            'image_path' => $imagePath,
            'is_published' => $request->boolean('is_published'),
        ]));

        $this->saveAttachments($request, $material);

        return back()->with('success', 'Materi berhasil ditambahkan.');
    }

    public function update(Request $request, Material $material)
    {
        abort_unless((int) $material->teacher_id === (int) Auth::id(), 403);

        $validated = $this->validateMaterial($request);

        $this->validateYoutube($validated['youtube_url'] ?? null);

        $scope = $this->resolveClassScope($request);

        $imagePath = $material->image_path;

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')
                ->store('materials/images', 'public');

            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            $imagePath = $newImagePath;
        }

        $material->update(array_merge($scope, [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'content' => $validated['content'] ?? null,
            'subject' => $validated['subject'],
            'topic' => $validated['topic'] ?? null,
            'youtube_url' => $validated['youtube_url'] ?? null,
            'image_path' => $imagePath,
            'is_published' => $request->boolean('is_published'),
        ]));

        $this->saveAttachments($request, $material);

        return back()->with('success', 'Materi berhasil diperbarui.');
    }

    private function saveAttachments(Request $request, Material $material): void
    {
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('materials', 'public');

                MaterialAttachment::create([
                    'material_id' => $material->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }
    }

    public function destroy(Material $material)
    {
        abort_unless((int) $material->teacher_id === (int) Auth::id(), 403);

        foreach ($material->attachments as $attachment) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        if ($material->image_path) {
            Storage::disk('public')->delete($material->image_path);
        }

        $material->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }
}
