<?php

namespace App\Http\Requests\Phong;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusPhongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('phong.update_status') ?? false;
    }

    public function rules(): array
    {
        return [
            'trang_thai' => 'required|in:trong,dang_o,dang_don,bao_tri',
        ];
    }

    public function messages(): array
    {
        return [
            'trang_thai.required' => 'Vui lòng chọn trạng thái vận hành.',
            'trang_thai.in' => 'Trạng thái vận hành không hợp lệ.',
        ];
    }
}
