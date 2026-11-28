<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PolicyRequest;
use App\Models\Policy;
use App\Services\EditorImageService;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PolicyController extends Controller
{
    public function index(): View
    {
        return view('admin.policies.index', [
            'policies' => Policy::query()->latest('updated_at')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.policies.create');
    }

    public function store(PolicyRequest $request): RedirectResponse
    {
        $policy = Policy::query()->create($request->toModelData());

        return redirect()->route('admin.policies.edit', $policy)->with('success', 'Thêm chính sách thành công.');
    }

    public function edit(Policy $policy): View
    {
        return view('admin.policies.edit', compact('policy'));
    }

    public function update(
        PolicyRequest $request,
        Policy $policy,
        EditorImageService $editorImages,
        ImageUploadService $uploader,
    ): RedirectResponse
    {
        $oldContent = $policy->content;
        $data = $request->toModelData();

        $policy->update($data);
        $editorImages->deleteRemoved($oldContent, $data['content'], $uploader);

        return redirect()->route('admin.policies.edit', $policy)->with('success', 'Cập nhật chính sách thành công.');
    }

    public function destroy(
        Policy $policy,
        EditorImageService $editorImages,
        ImageUploadService $uploader,
    ): RedirectResponse
    {
        $editorImages->deletePaths(
            $editorImages->extractPaths($policy->content),
            $uploader,
        );
        $policy->delete();

        return redirect()->route('admin.policies.index')->with('success', 'Xóa chính sách thành công.');
    }
}
