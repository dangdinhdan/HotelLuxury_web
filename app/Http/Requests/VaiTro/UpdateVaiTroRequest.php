<?php

namespace App\Http\Requests\VaiTro;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVaiTroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('vai_tro.update') ?? false;
    }

    public function rules(): array
    {
        $vaiTroId = $this->route('vai_tro');
        if (is_object($vaiTroId)) {
            $vaiTroId = $vaiTroId->id;
        }

        return [
            'ten_vai_tro' => 'required|string|max:100|unique:vai_tros,ten_vai_tro,' . $vaiTroId,
            'quyen_ids' => 'nullable|array',
            'quyen_ids.*' => 'integer|exists:quyens,id',
        ];
    }

    public function messages(): array
    {
        return [
            'ten_vai_tro.required' => 'Vui lòng nhập tên vai trò.',
            'ten_vai_tro.max' => 'Tên vai trò không được vượt quá 100 ký tự.',
            'ten_vai_tro.unique' => 'Tên vai trò này đã tồn tại trong hệ thống.',
            'quyen_ids.array' => 'Danh sách quyền không hợp lệ.',
            'quyen_ids.*.exists' => 'Quyền được chọn không tồn tại.',
        ];
    }
}
