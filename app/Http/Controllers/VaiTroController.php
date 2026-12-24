<?php

namespace App\Http\Controllers;

use App\Http\Requests\VaiTro\StoreVaiTroRequest;
use App\Http\Requests\VaiTro\UpdateVaiTroRequest;
use App\Services\VaiTroService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VaiTroController extends Controller
{
    public function __construct(
        protected VaiTroService $vaiTroService
    ) {}

    public function index(): View
    {
        $vaiTros = $this->vaiTroService->getAll();
        $quyenGroups = $this->vaiTroService->getPermissionsGrouped();

        return view('admin.vai-tros.index', compact('vaiTros', 'quyenGroups'));
    }

    public function create(): View
    {
        $quyenGroups = $this->vaiTroService->getPermissionsGrouped();

        return view('admin.vai-tros.create', compact('quyenGroups'));
    }

    public function store(StoreVaiTroRequest $request): RedirectResponse
    {
        $this->vaiTroService->create($request->validated());

        return redirect()->route('admin.vai-tros.index')
            ->with('success', 'Thêm vai trò mới thành công!');
    }

    public function edit(int $id): View
    {
        $vaiTro = $this->vaiTroService->findById($id);

        if (! $vaiTro) {
            abort(404, 'Vai trò không tồn tại.');
        }

        $quyenGroups = $this->vaiTroService->getPermissionsGrouped();

        return view('admin.vai-tros.edit', compact('vaiTro', 'quyenGroups'));
    }

    public function update(UpdateVaiTroRequest $request, int $id): RedirectResponse
    {
        $this->vaiTroService->update($id, $request->validated());

        return redirect()->route('admin.vai-tros.index')
            ->with('success', 'Cập nhật vai trò thành công!');
    }

    public function destroy(int $id): RedirectResponse
    {
        if ($id <= 3) {
            return redirect()->route('admin.vai-tros.index')
                ->withErrors(['error' => 'Không thể xóa các vai trò cốt lõi của hệ thống!']);
        }

        $this->vaiTroService->delete($id);

        return redirect()->route('admin.vai-tros.index')
            ->with('success', 'Đã xóa vai trò thành công!');
    }
}
